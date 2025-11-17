<option value="">Select</option>
@foreach($items as $item)
    <option value="{{ $item->id }}">{{ $item->name ?? $item->code }}</option>
@endforeach
