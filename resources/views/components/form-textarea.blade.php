@props(['name', 'label', 'value' => ''])

<div class="mb-5">

    <label for="{{ $name }}"
           class="block text-sm font-medium text-gray-700 mb-2">

        {{ $label }}

    </label>

    <textarea
        id="{{ $name }}"
        name="{{ $name }}"
        {{ $attributes }}
        class="w-full px-3 py-2 border border-gray-300
               rounded-md bg-white
               focus:outline-none focus:ring-2
               focus:ring-blue-500 focus:border-blue-500"
    >{{ old($name, $value) }}</textarea>

    @error($name)

        <p class="mt-1 text-sm text-red-600">
            {{ $message }}
        </p>

    @enderror

</div>