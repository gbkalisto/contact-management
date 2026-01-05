@if ($contacts->count())
    @foreach ($contacts as $contact)
        <tr id="row_{{ $contact->id }}">
            <td>{{ $contact->name }}</td>
            <td>{{ $contact->email ?? '' }}</td>
            <td>{{ $contact->phone ?? '' }}</td>
            <td>{{ ucfirst($contact->gender) }}</td>

            <td>
                @forelse($contact->customFieldValues as $cf)
                    <div>
                        <strong>{{ $cf->field->name }}:</strong>
                        {{ $cf->value }}
                    </div>
                @empty
                    <span class="text-muted">N/A</span>
                @endforelse
            </td>

            <td>
                @if ($contact->profile_image)
                    <img src="{{ asset('storage/' . $contact->profile_image) }}" class="rounded-circle" width="50"
                        height="50">
                @else
                    <span class="text-muted">No Image</span>
                @endif
            </td>

            <td>
                @if ($contact->is_merged)
                    <button class="btn btn-secondary btn-sm" title="Action not allowed">Merged</button>
                @else
                    <button class="btn btn-success btn-sm mergeBtn" data-id="{{ $contact->id }}">Merge</button>
                    <button class="btn btn-sm btn-warning editBtn" data-id="{{ $contact->id }}">Edit</button>
                    <button class="btn btn-sm btn-danger deleteBtn" data-id="{{ $contact->id }}">Delete</button>
                @endif
                {{-- <button class="btn btn-success btn-sm mergeBtn" data-id="{{ $contact->id }}">Merge</button>
                <button class="btn btn-warning btn-sm editBtn" data-id="{{ $contact->id }}">Edit</button>
                <button class="btn btn-danger btn-sm deleteBtn" data-id="{{ $contact->id }}">Delete</button> --}}
            </td>
        </tr>
    @endforeach
@else
    <tr>
        <td colspan="7" class="text-center text-muted">
            No records found
        </td>
    </tr>
@endif
