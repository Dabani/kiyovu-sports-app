<?php

namespace App\Http\Controllers\Governance;

use App\Http\Controllers\Controller;
use App\Models\CandidateStatus;
use App\Models\ElectionCandidate;
use App\Models\ElectionCycle;
use App\Models\ElectionResult;
use App\Services\Notifications\NotificationService;
use App\Support\Reporting\ReportableQuery;
use Illuminate\Http\Request;

/** M11 — Electoral Commission & Elections. */
class ElectionController extends Controller
{
    private const REPORT_CONFIG = [
        'searchable' => ['title'],
        'filterable' => ['organizational_position_id', 'status_id'],
        'sortable' => ['voting_at', 'created_at'],
        'default_sort' => ['voting_at', 'desc'],
    ];

    public function __construct(private readonly NotificationService $notifications)
    {
    }

    public function index(Request $request)
    {
        $query = ElectionCycle::query()->with(['position', 'status'])->withCount('candidates');
        $query = ReportableQuery::apply($query, $request, self::REPORT_CONFIG);

        return $query->paginate(ReportableQuery::perPage($request));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'organizational_position_id' => ['required', 'exists:organizational_positions,id'],
            'title' => ['required', 'string', 'max:255'],
            'nomination_opens_at' => ['required', 'date'],
            'nomination_closes_at' => ['required', 'date', 'after:nomination_opens_at'],
            'voting_at' => ['required', 'date', 'after:nomination_closes_at'],
            'status_id' => ['required', 'exists:election_cycle_statuses,id'],
        ]);

        $cycle = ElectionCycle::create([...$validated, 'managed_by_user_id' => $request->user()->id]);

        return $cycle->load(['position', 'status']);
    }

    public function show(ElectionCycle $electionCycle)
    {
        return $electionCycle->load(['position', 'status', 'candidates.user', 'candidates.status', 'candidates.result']);
    }

    public function update(Request $request, ElectionCycle $electionCycle)
    {
        $validated = $request->validate(['status_id' => ['sometimes', 'exists:election_cycle_statuses,id']]);
        $electionCycle->update($validated);

        return $electionCycle->fresh(['position', 'status']);
    }

    /** Form ELEC-002/003: candidacy declaration. */
    public function nominate(Request $request, ElectionCycle $electionCycle)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'manifesto' => ['nullable', 'string'],
        ]);

        $nominatedStatusId = CandidateStatus::where('code', 'nominated')->value('id');

        $candidate = ElectionCandidate::create([
            'election_cycle_id' => $electionCycle->id,
            'user_id' => $validated['user_id'],
            'manifesto' => $validated['manifesto'] ?? null,
            'status_id' => $nominatedStatusId,
        ]);

        return $candidate->load(['user', 'status']);
    }

    /** Form ELEC-004/005: results certification. */
    public function certifyResults(Request $request, ElectionCycle $electionCycle)
    {
        $validated = $request->validate([
            'results' => ['required', 'array'],
            'results.*.election_candidate_id' => ['required', 'exists:election_candidates,id'],
            'results.*.votes_received' => ['required', 'integer', 'min:0'],
        ]);

        $results = collect($validated['results']);
        $winnerCandidateId = $results->sortByDesc('votes_received')->first()['election_candidate_id'] ?? null;

        $electedStatusId = CandidateStatus::where('code', 'elected')->value('id');
        $notElectedStatusId = CandidateStatus::where('code', 'not_elected')->value('id');

        foreach ($results as $result) {
            $isWinner = $result['election_candidate_id'] === $winnerCandidateId;

            ElectionResult::updateOrCreate(
                ['election_candidate_id' => $result['election_candidate_id']],
                [
                    'votes_received' => $result['votes_received'],
                    'is_winner' => $isWinner,
                    'certified_by_user_id' => $request->user()->id,
                    'certified_at' => now()->toDateString(),
                ]
            );

            $candidate = ElectionCandidate::find($result['election_candidate_id']);
            $candidate?->update(['status_id' => $isWinner ? $electedStatusId : $notElectedStatusId]);

            if ($candidate && $isWinner) {
                $this->notifications->send(
                    eventCode: 'election_won',
                    user: $candidate->user,
                    placeholders: ['full_name' => $candidate->user->full_name, 'position_title' => $electionCycle->position?->title_en],
                );
            }
        }

        return $electionCycle->fresh(['candidates.user', 'candidates.status', 'candidates.result']);
    }
}
