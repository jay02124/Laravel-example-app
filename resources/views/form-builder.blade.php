<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Laravel Form Builder</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <!-- Tailwind CSS -->
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">

  <style>
    .draggable-item { cursor: move; }
    .field-item {
      border: 1px solid #e5e7eb;
      padding: 12px;
      border-radius: 8px;
      margin-bottom: 10px;
      background-color: #f9fafb;
      position: relative;
    }
    .sortable-placeholder {
      background: #e0f2fe;
      border: 2px dashed #38bdf8;
      height: 90px;
      margin-bottom: 10px;
      border-radius: 6px;
    }
  </style>
</head>
<body class="bg-gray-100">

<div class="max-w-7xl mx-auto p-6">
  <h2 class="text-3xl font-bold mb-6 text-center">🛠️ Laravel Form Builder (Single Input + Dropdown)</h2>

  <form method="POST" action="{{ route('form.save') }}" onsubmit="return prepareFormJson()" class="bg-white p-6 rounded-lg shadow">
    @csrf

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <!-- Left Panel -->
      <div class="bg-gray-50 p-4 rounded-md border">
        <h3 class="text-lg font-semibold mb-4">Available Fields</h3>
        <div id="field-list" class="space-y-2">
          @foreach([
            'text', 'number', 'email', 'select', 'color', 'tel', 'radio',
            'checkbox', 'date', 'time', 'datetime-local', 'month', 'week',
            'file', 'hidden', 'image', 'range', 'search', 'url', 'password',
            'submit', 'reset', 'button'
          ] as $type)
            <div class="draggable-item p-2 bg-white border rounded shadow-sm" data-type="{{ $type }}">
              <span class="capitalize">{{ $type }}</span>
            </div>
          @endforeach
        </div>
      </div>

      <!-- Right Panel -->
      <div id="form-area" class="bg-white min-h-[400px] p-4 rounded-md border border-blue-300">
        <h3 class="text-lg font-semibold mb-4 text-blue-600">Drop Fields Below</h3>
      </div>
    </div>

    <div class="mt-6 flex flex-col md:flex-row justify-between items-center gap-4">
      <input type="text" name="name" placeholder="Enter Form Name" required class="w-full md:w-1/2 px-4 py-2 border border-gray-300 rounded">
      <input type="hidden" name="fields" id="form-fields-json">
      <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded">
        💾 Save Form
      </button>
    </div>
  </form>
</div>

<!-- Edit Modal -->
<div id="edit-modal" class="fixed z-50 top-0 left-0 w-full h-full bg-black bg-opacity-40 flex items-center justify-center hidden">
  <div class="bg-white p-6 rounded-lg w-96 relative">
    <h3 class="text-xl font-semibold mb-4">Edit Field</h3>
    <input type="hidden" id="edit-target-id">
    <div class="space-y-3">
      <div>
        <label class="block font-medium">Label</label>
        <input type="text" id="edit-label" class="w-full border px-3 py-2 rounded">
      </div>
      <div>
        <label class="block font-medium">Help Text</label>
        <input type="text" id="edit-help-text" class="w-full border px-3 py-2 rounded">
      </div>
      <div>
        <label class="block font-medium">Placeholder</label>
        <input type="text" id="edit-placeholder" class="w-full border px-3 py-2 rounded">
      </div>
      <div>
        <label class="block font-medium">Value</label>
        <input type="text" id="edit-value" class="w-full border px-3 py-2 rounded">
      </div>
      <div>
        <label class="block font-medium">Class</label>
        <input type="text" id="edit-class" class="w-full border px-3 py-2 rounded">
      </div>
      <div>
        <label><input type="checkbox" id="edit-required"> Required</label>
      </div>
    </div>
    <div class="mt-4 flex justify-end gap-2">
      <button onclick="closeModal()" class="px-4 py-2 bg-gray-300 rounded">Cancel</button>
      <button onclick="saveEdit()" class="px-4 py-2 bg-blue-600 text-white rounded">Save</button>
    </div>
  </div>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
<script>
  let fieldCounter = 0;

  $(function () {
    $(".draggable-item").draggable({ helper: "clone" });

    $("#form-area").droppable({
      accept: ".draggable-item",
      drop: function (event, ui) {
        const type = ui.draggable.data("type");
        const label = prompt("Enter label for: " + type, type.charAt(0).toUpperCase() + type.slice(1));
        if (!label) return;

        const baseName = label.toLowerCase().replace(/\s+/g, '_') + "_" + fieldCounter++;
        const id = "field_" + baseName;

        let inputHTML = '';

        if (type === 'select') {
          inputHTML = `
            <select name="${baseName}" class="w-full px-3 py-2 border rounded mt-1">
              <option value="">Select</option>
              <option value="option1">Option 1</option>
              <option value="option2">Option 2</option>
            </select>
          `;
        } else {
          inputHTML = `
            <input type="${type}" name="${baseName}" class="w-full px-3 py-2 border rounded mt-1" />
          `;
        }

        const html = `
          <div class="field-item" id="${id}"
              data-type="${type}" data-label="${label}" data-name="${baseName}"
              data-help-text="" data-class="" data-placeholder="" data-value="" data-required="false">
            <label class="field-label">${label}</label>
            ${inputHTML}
            <small class="text-gray-500 help-text mt-1 block"></small>
            <div class="absolute top-2 right-2 flex gap-2">
              <span class="text-blue-600 cursor-pointer text-sm" onclick="openEdit('${id}')">✏️</span>
              <span class="text-red-600 cursor-pointer text-sm" onclick="removeField('${id}')">🗑️</span>
            </div>
          </div>
        `;
        $(this).append(html);
      }
    });

    $("#form-area").sortable({
      items: ".field-item",
      placeholder: "sortable-placeholder",
      forcePlaceholderSize: true,
    });
  });

  function openEdit(id) {
    const el = $('#' + id);
    $('#edit-target-id').val(id);
    $('#edit-label').val(el.data('label'));
    $('#edit-help-text').val(el.data('help-text'));
    $('#edit-placeholder').val(el.data('placeholder'));
    $('#edit-value').val(el.data('value'));
    $('#edit-class').val(el.data('class'));
    $('#edit-required').prop('checked', el.data('required') === true || el.data('required') === "true");
    $('#edit-modal').removeClass('hidden');
  }

  function closeModal() {
    $('#edit-modal').addClass('hidden');
  }

  function saveEdit() {
    const id = $('#edit-target-id').val();
    const el = $('#' + id);

    const label = $('#edit-label').val();
    const helpText = $('#edit-help-text').val();
    const placeholder = $('#edit-placeholder').val();
    const value = $('#edit-value').val();
    const className = $('#edit-class').val();
    const required = $('#edit-required').is(':checked');

    el.data('label', label);
    el.data('help-text', helpText);
    el.data('placeholder', placeholder);
    el.data('value', value);
    el.data('class', className);
    el.data('required', required);

    el.find('.field-label').text(label);
    el.find('.help-text').text(helpText);

    const input = el.find('input, select');
    input.attr('placeholder', placeholder);
    input.val(value);
    input.attr('class', 'w-full px-3 py-2 border rounded mt-1 ' + className);
    input.prop('required', required);

    closeModal();
  }

  function removeField(id) {
    if (confirm("Are you sure you want to delete this field?")) {
      $('#' + id).remove();
    }
  }

  function prepareFormJson() {
    const fields = [];
    $(".field-item").each(function () {
      fields.push({
        type: $(this).data("type"),
        label: $(this).data("label"),
        help_text: $(this).data("help-text"),
        name: $(this).data("name"),
        class: $(this).data("class"),
        placeholder: $(this).data("placeholder"),
        value: $(this).data("value"),
        required: $(this).data("required"),
      });
    });
    $('#form-fields-json').val(JSON.stringify(fields));
    return true;
  }
</script>

</body>
</html>
