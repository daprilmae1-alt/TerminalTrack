@props(['view' => null, 'edit' => null, 'delete' => null])
 
<div class="tt-actions">
    @if ($view)
        <a href="{{ $view }}" class="tt-icon-btn" title="View"><i class="bi bi-eye"></i> View</a>
    @endif
    @if ($edit)
        <a href="{{ $edit }}" class="tt-icon-btn" title="Edit"><i class="bi bi-pencil-square"></i> Edit</a>
    @endif
    @if ($delete)
        <a href="{{ $delete }}" class="tt-icon-btn tt-icon-btn--danger" title="Delete"><i class="bi bi-trash"></i> Delete</a>
    @endif
</div>
 