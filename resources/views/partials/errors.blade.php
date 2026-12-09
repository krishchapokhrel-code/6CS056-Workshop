@if ($errors->any())
    <div style="background-color: #f8d7da; color: #721c24; padding: 12px; margin-bottom: 15px;">
        <strong>Please fix the following errors:</strong>

        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

