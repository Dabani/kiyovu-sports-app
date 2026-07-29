import { useEditor } from '@tiptap/react';
import StarterKit from '@tiptap/starter-kit';
import Link from '@tiptap/extension-link';
import Underline from '@tiptap/extension-underline';
import { RichTextEditor } from '@mantine/tiptap';
import { useEffect } from 'react';

interface Props {
  label?: string;
  value: string;
  onChange: (html: string) => void;
  minHeight?: number;
}

/**
 * Requirement (user request): a free rich text editor for long-text fields.
 * Mantine ships its own official Tiptap-based editor (@mantine/tiptap) — no
 * third-party library needed. Used for meeting agendas/minutes, commission
 * work-plan objectives, case summaries, and any other long-text field
 * across the governance modules.
 */
export function RichTextField({ label, value, onChange, minHeight = 160 }: Props) {
  const editor = useEditor({
    extensions: [StarterKit, Link, Underline],
    content: value || '',
    onUpdate: ({ editor }) => onChange(editor.getHTML()),
  });

  // Keep editor content in sync when `value` changes externally (e.g. form reset)
  useEffect(() => {
    if (editor && value !== editor.getHTML()) {
      editor.commands.setContent(value || '');
    }
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [value]);

  return (
    <div>
      {label && <label style={{ fontSize: 14, fontWeight: 500, display: 'block', marginBottom: 4 }}>{label}</label>}
      <RichTextEditor editor={editor} style={{ minHeight }}>
        <RichTextEditor.Toolbar sticky stickyOffset={0}>
          <RichTextEditor.ControlsGroup>
            <RichTextEditor.Bold />
            <RichTextEditor.Italic />
            <RichTextEditor.Underline />
            <RichTextEditor.BulletList />
            <RichTextEditor.OrderedList />
            <RichTextEditor.Link />
          </RichTextEditor.ControlsGroup>
        </RichTextEditor.Toolbar>
        <RichTextEditor.Content />
      </RichTextEditor>
    </div>
  );
}
