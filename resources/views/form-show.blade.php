<!DOCTYPE html>
<html>
<head>
  <title>Form View - {{ $form->name }}</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 p-6">

<div class="max-w-3xl mx-auto bg-white p-6 rounded shadow">
  <h1 class="text-2xl font-bold mb-4">{{ $form->name }}</h1>

  <form class="space-y-4">
    @php
      $fields = json_decode($form->fields, true);
    @endphp

    @foreach ($fields as $field)
      <div>
        <label class="block font-semibold mb-1">{{ $field['label'] }}</label>

        @if ($field['type'] === 'select')
          <select
            name="{{ $field['name'] }}"
            class="w-full px-4 py-2 border rounded {{ $field['class'] ?? '' }}"
            {{ !empty($field['required']) ? 'required' : '' }}
          >
            <option value="">Select</option>
            <option value="option1">Option 1</option>
            <option value="option2">Option 2</option>
          </select>
        @else
          <input
            type="{{ $field['type'] }}"
            name="{{ $field['name'] }}"
            placeholder="{{ $field['placeholder'] ?? '' }}"
            value="{{ $field['value'] ?? '' }}"
            class="w-full px-4 py-2 border rounded {{ $field['class'] ?? '' }}"
            {{ !empty($field['required']) ? 'required' : '' }}
          >
        @endif

        @if (!empty($field['help_text']))
          <small class="text-gray-500">{{ $field['help_text'] }}</small>
        @endif
      </div>
    @endforeach

    <button type="submit" class="mt-6 bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded">
      Submit
    </button>
  </form>
</div>

</body>
</html>
