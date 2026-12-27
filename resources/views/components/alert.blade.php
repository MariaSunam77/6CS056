@props(['type' => 'success'])

@if(session($type))

    <div class="mb-5 p-4 rounded-lg border
                border-green-200 bg-green-50 text-green-700">

        {{ session($type) }}

    </div>

@endif