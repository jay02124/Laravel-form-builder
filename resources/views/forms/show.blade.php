<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $form->name }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .form-container { max-width: 800px; margin: 50px auto; }
        .custom-field { display: none; }
        .section-container { margin-bottom: 20px; padding: 20px; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="container form-container">
        <h2>{{ $form->name }}</h2>
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        <form action="{{ route('forms.submit', $form->slug) }}" method="POST">
            @csrf
            @foreach ($form->structure['containers'] as $container)
                <div class="section-container" style="background-color: {{ $container['bgColor'] }}; border: 1px {{ $container['borderStyle'] }} #ced4da;">
                    <h4>{{ $container['label'] }}</h4>
                    @foreach ($container['fields'] as $field)
                        @if ($field['type'] === 'header')
                            <h3 class="{{ $field['class'] }}">{{ $field['label'] }}</h3>
                        @elseif ($field['type'] === 'hr')
                            <hr class="{{ $field['class'] }}">
                        @elseif ($field['type'] === 'button')
                            <button type="submit" class="btn btn-primary {{ $field['class'] }}">{{ $field['label'] }}</button>
                        @elseif ($field['type'] === 'text')
                            <div class="mb-3">
                                <label for="{{ $field['name'] }}" class="form-label">{{ $field['label'] }}</label>
                                <input type="text" class="form-control {{ $field['class'] }}" id="{{ $field['name'] }}"
                                       name="{{ $field['name'] }}" placeholder="{{ $field['placeholder'] }}"
                                       {{ $field['isRequired'] ? 'required' : '' }} value="{{ $field['value'] }}">
                            </div>
                        @elseif ($field['type'] === 'textarea')
                            <div class="mb-3">
                                <label for="{{ $field['name'] }}" class="form-label">{{ $field['label'] }}</label>
                                <textarea class="form-control {{ $field['class'] }}" id="{{ $field['name'] }}"
                                          name="{{ $field['name'] }}" placeholder="{{ $field['placeholder'] }}"
                                          {{ $field['isRequired'] ? 'required' : '' }}>{{ $field['value'] }}</textarea>
                            </div>
                        @elseif ($field['type'] === 'select')
                            <div class="mb-3">
                                <label for="{{ $field['name'] }}" class="form-label">{{ $field['label'] }}</label>
                                <select class="form-control {{ $field['class'] }}" id="{{ $field['name'] }}"
                                        name="{{ $field['name'] }}" {{ $field['isRequired'] ? 'required' : '' }}
                                        onchange="toggleCustomFields(this)">
                                    <option value="">{{ $field['placeholder'] }}</option>
                                    @foreach ($field['options'] as $option)
                                        <option value="{{ $option['value'] }}">{{ $option['label'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @elseif ($field['type'] === 'radio')
                            <div class="mb-3">
                                <label class="form-label">{{ $field['label'] }}</label>
                                @foreach ($field['options'] as $option)
                                    <div class="form-check">
                                        <input type="radio" class="form-check-input {{ $field['class'] }}"
                                               name="{{ $field['name'] }}" value="{{ $option['value'] }}"
                                               {{ $field['isRequired'] ? 'required' : '' }}
                                               onchange="toggleCustomFields(this)">
                                        <label class="form-check-label">{{ $option['label'] }}</label>
                                    </div>
                                @endforeach
                            </div>
                        @elseif ($field['type'] === 'checkbox')
                            <div class="mb-3">
                                <label class="form-label">{{ $field['label'] }}</label>
                                @foreach ($field['options'] as $option)
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input {{ $field['class'] }}"
                                               name="{{ $field['name'] }}[]" value="{{ $option['value'] }}">
                                        <label class="form-check-label">{{ $option['label'] }}</label>
                                    </div>
                                @endforeach
                            </div>
                        @elseif ($field['type'] === 'custom')
                            <div class="mb-3 custom-field" data-parent="{{ $field['parentField'] }}"
                                 data-parent-value="{{ $field['parentFieldValue'] }}">
                                <label for="{{ $field['name'] }}" class="form-label">{{ $field['label'] }}</label>
                                <input type="text" class="form-control {{ $field['class'] }}" id="{{ $field['name'] }}"
                                       name="{{ $field['name'] }}" placeholder="{{ $field['placeholder'] }}"
                                       {{ $field['isRequired'] ? 'required' : '' }} value="{{ $field['value'] }}">
                            </div>
                        @endif
                    @endforeach
                </div>
            @endforeach
        </form>
    </div>

    <script>
        function toggleCustomFields(element) {
            const value = element.value;
            const name = element.name;
            document.querySelectorAll(`.custom-field[data-parent="${name}"]`).forEach(field => {
                field.style.display = field.dataset.parentValue === value ? 'block' : 'none';
            });
        }
    </script>
</body>
</html>