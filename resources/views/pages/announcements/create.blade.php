@extends('layouts.app')

@section('title', 'Add Announcement')

@section('content')
    <x-page-banner title="Add Announcement" subtitle="Create a new announcement for passengers and users." />

    @if ($errors->any())
        <div class="ta-alert">
            <strong>Please fix the following:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('announcements.store') }}" method="POST" enctype="multipart/form-data" id="announcementForm">
        @csrf

        {{-- ANNOUNCEMENT DETAILS --}}
        <x-card title="Announcement Details" icon="bi-megaphone">
            <div class="ta-fields">

                <div class="tt-field">
                    <label for="title">Title <span class="ta-req">*</span></label>
                    <input type="text" id="title" name="title" class="tt-input"
                           placeholder="Enter announcement title..." value="{{ old('title') }}" required>
                </div>

                <div class="tt-field">
                    <label for="category">Category</label>
                    <select id="category" name="category" class="tt-select">
                        <option value="">Select category</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category }}" @selected(old('category') === $category)>{{ $category }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="tt-field">
                    <label for="publish_date">Publish Date <span class="ta-req">*</span></label>
                    <input type="date" id="publish_date" name="publish_date" class="tt-input"
                           value="{{ old('publish_date', date('Y-m-d')) }}" required>
                </div>

                <div class="tt-field">
                    <label for="status">Status</label>
                    <select id="status" name="status" class="tt-select" required>
                        @foreach ($statuses as $status)
                            <option value="{{ $status }}" @selected(old('status', 'Active') === $status)>{{ $status }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="tt-field ta-full">
                    <label>Message <span class="ta-req">*</span></label>

                    <div class="ta-editor">
                        <div class="ta-toolbar">
                            <button type="button" data-cmd="bold" title="Bold"><i class="bi bi-type-bold"></i></button>
                            <button type="button" data-cmd="italic" title="Italic"><i class="bi bi-type-italic"></i></button>
                            <button type="button" data-cmd="underline" title="Underline"><i class="bi bi-type-underline"></i></button>
                            <span class="ta-sep"></span>
                            <button type="button" data-cmd="insertUnorderedList" title="Bullet list"><i class="bi bi-list-ul"></i></button>
                            <button type="button" data-cmd="insertOrderedList" title="Numbered list"><i class="bi bi-list-ol"></i></button>
                            <button type="button" data-cmd="justifyLeft" title="Align left"><i class="bi bi-text-left"></i></button>
                            <button type="button" data-cmd="justifyCenter" title="Align center"><i class="bi bi-text-center"></i></button>
                            <button type="button" data-cmd="justifyRight" title="Align right"><i class="bi bi-text-right"></i></button>
                            <button type="button" id="taLink" title="Insert link"><i class="bi bi-link-45deg"></i></button>
                            <button type="button" id="taTable" title="Insert table"><i class="bi bi-table"></i></button>
                            <span class="ta-sep"></span>
                            <button type="button" data-cmd="undo" title="Undo"><i class="bi bi-arrow-counterclockwise"></i></button>
                            <button type="button" data-cmd="redo" title="Redo"><i class="bi bi-arrow-clockwise"></i></button>
                        </div>

                        <div id="taEditor" class="ta-area" contenteditable="true"
                             data-placeholder="Write your announcement message here...">{!! old('message') !!}</div>
                    </div>

                    <textarea name="message" id="taMessage" hidden>{{ old('message') }}</textarea>
                </div>
            </div>
        </x-card>

        <div class="ta-gap"></div>

        {{-- ATTACHMENT --}}
        <x-card title="Attachment (Optional)" icon="bi-paperclip">
            <label for="attachment" class="ta-upload" id="taUpload">
                <i class="bi bi-cloud-arrow-up"></i>
                <span id="taUploadText">Upload image or document (optional)</span>
            </label>
            <input type="file" id="attachment" name="attachment" hidden
                   accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">
        </x-card>

        <div class="ta-actions">
            <a href="{{ route('announcements.index') }}" class="tt-btn ta-cancel">
                <i class="bi bi-x-lg"></i> Cancel
            </a>
            <button type="submit" class="tt-btn tt-btn--primary">
                <i class="bi bi-save"></i> Publish Announcement
            </button>
        </div>
    </form>

    <style>
        .ta-fields { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1rem 1.5rem; }
        .ta-full { grid-column: 1 / -1; }
        .ta-gap { height: 1.25rem; }
        .ta-req { color: #d62828; }

        .ta-editor { border: 1px solid #d3e0f2; border-radius: 8px; overflow: hidden; background: #fff; }
        .ta-toolbar { display: flex; flex-wrap: wrap; align-items: center; gap: .25rem; padding: .5rem .75rem; background: #f3f6fb; border-bottom: 1px solid #d3e0f2; }
        .ta-toolbar button { width: 34px; height: 34px; border: 0; background: transparent; border-radius: 6px; color: #1f2d3d; font-size: 1.05rem; cursor: pointer; }
        .ta-toolbar button:hover { background: #dfeafb; color: #0a5bd3; }
        .ta-sep { width: 1px; height: 22px; background: #d3e0f2; margin: 0 .35rem; }
        .ta-area { min-height: 130px; padding: .9rem 1rem; outline: none; }
        .ta-area:empty::before { content: attr(data-placeholder); color: #8a97a8; }
        .ta-area table { border-collapse: collapse; width: 100%; }
        .ta-area td { border: 1px solid #c9dbf4; padding: .4rem; }

        .ta-upload { display: flex; align-items: center; justify-content: center; gap: .6rem; padding: 1.1rem; border: 1.5px dashed #9db9e3; border-radius: 8px; background: #f7faff; color: #0a3d8f; cursor: pointer; }
        .ta-upload:hover { background: #eef4fd; }
        .ta-upload i { font-size: 1.8rem; color: #0a5bd3; }

        .ta-actions { display: flex; justify-content: flex-end; gap: .75rem; margin-top: 1.25rem; }
        .ta-cancel { background: #fff; color: #0a5bd3; border: 1.5px solid #0a5bd3; text-decoration: none; }
        .ta-cancel:hover { background: #eef4fd; color: #0a5bd3; }
        .ta-alert { margin-bottom: 1rem; padding: .8rem 1rem; background: #fdecec; border: 1px solid #f5c2c2; border-radius: 8px; color: #8a1f1f; }
        .ta-alert ul { margin: .4rem 0 0 1.1rem; padding: 0; }
        @media (max-width: 900px) {
            .ta-fields { grid-template-columns: 1fr; }
        }
    </style>

    <script>
        (function () {
            const editor  = document.getElementById('taEditor');
            const message = document.getElementById('taMessage');
            const form    = document.getElementById('announcementForm');

            // Toolbar buttons
            document.querySelectorAll('.ta-toolbar [data-cmd]').forEach(btn => {
                btn.addEventListener('mousedown', e => e.preventDefault());
                btn.addEventListener('click', () => {
                    document.execCommand(btn.dataset.cmd, false, null);
                    editor.focus();
                });
            });

            document.getElementById('taLink').addEventListener('click', () => {
                const url = prompt('Enter link URL (https://...)');
                if (url) document.execCommand('createLink', false, url);
                editor.focus();
            });

            document.getElementById('taTable').addEventListener('click', () => {
                const row = '<tr><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td></tr>';
                document.execCommand('insertHTML', false, '<table>' + row + row + '</table><br>');
                editor.focus();
            });

            // Copy editor content into the hidden textarea before submit
            form.addEventListener('submit', e => {
                const text = editor.innerText.trim();
                message.value = text === '' ? '' : editor.innerHTML;
                if (text === '') {
                    e.preventDefault();
                    alert('Please write your announcement message.');
                    editor.focus();
                }
            });

            // Show the chosen file name
            document.getElementById('attachment').addEventListener('change', function () {
                document.getElementById('taUploadText').textContent =
                    this.files.length ? this.files[0].name : 'Upload image or document (optional)';
            });
        })();
    </script>
@endsection