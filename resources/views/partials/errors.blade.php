@if ($errors->any())
    <div style="color: red; border: 1px solid red; padding: 8px; margin-bottom: 16px;">
        <strong>Please fix the following errors:</strong>

        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
