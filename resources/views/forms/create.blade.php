<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .sidebar {
            width: 250px;
            border-right: 1px solid #dee2e6;
            padding: 20px;
            background: #f8f9fa;
            height: 100vh;
            overflow-y: auto;
        }
        .canvas {
            flex: 1;
            padding: 20px;
            background: #ffffff;
            min-height: 100vh;
            border-left: 1px solid #dee2e6;
        }
        .draggable {
            cursor: move;
            padding: 10px;
            margin: 10px 0;
            background: #e9ecef;
            border-radius: 5px;
            transition: background 0.2s;
        }
        .draggable:hover {
            background: #d1d4d7;
        }
        .container-item {
            border: 1px solid #ced4da;
            border-radius: 5px;
            padding: 15px;
            margin-bottom: 15px;
            background: #f1f3f5;
            position: relative;
        }
        .container-item.dragging {
            opacity: 0.5;
        }
        .field {
            padding: 10px;
            margin: 5px 0;
            border: 1px dashed #adb5bd;
            border-radius: 4px;
            background: #fff;
            cursor: move;
        }
        .field.dragging {
            opacity: 0.5;
        }
        .container-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }
        .modal-content {
            max-width: 700px;
        }
        .btn-sm {
            margin-left: 5px;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-3 sidebar">
                <h4 class="mb-4">Form Elements</h4>
                <div class="draggable" data-type="container">Container</div>
                <div class="draggable" data-type="header">Header</div>
                <div class="draggable" data-type="text">Text Input</div>
                <div class="draggable" data-type="textarea">Textarea</div>
                <div class="draggable" data-type="select">Dropdown</div>
                <div class="draggable" data-type="radio">Radio</div>
                <div class="draggable" data-type="checkbox">Checkbox</div>
                <div class="draggable" data-type="hr">Divider</div>
                <div class="draggable" data-type="button">Button</div>
                <div class="draggable" data-type="custom">Custom Field</div>
            </div>
            <div class="col-md-9">
                <h2 class="mb-4">Create Form</h2>
                <form id="formBuilder" action="{{ route('forms.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="formName" class="form-label">Form Name</label>
                        <input type="text" class="form-control" id="formName" name="name" required>
                    </div>
                    <div class="canvas" id="canvas"></div>
                    <input type="hidden" name="structure" id="structure">
                    <button type="submit" class="btn btn-primary mt-3">Save Form</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal for Field/Container Settings -->
    <div class="modal fade" id="fieldModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Settings</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3" id="containerSettings" style="display: none;">
                        <label class="form-label">Container Label</label>
                        <input type="text" class="form-control" id="containerLabel">
                        <label class="form-label">Background Color</label>
                        <input type="color" class="form-control" id="containerBgColor">
                        <label class="form-label">Border Style</label>
                        <select class="form-control" id="containerBorderStyle">
                            <option value="solid">Solid</option>
                            <option value="dashed">Dashed</option>
                            <option value="dotted">Dotted</option>
                        </select>
                    </div>
                    <div class="mb-3" id="fieldSettings">
                        <label class="form-label">Name</label>
                        <input type="text" class="form-control" id="fieldName">
                        <label class="form-label">Label</label>
                        <input type="text" class="form-control" id="fieldLabel">
                        <label class="form-label">Value</label>
                        <input type="text" class="form-control" id="fieldValue">
                        <label class="form-label">Class</label>
                        <input type="text" class="form-control" id="fieldClass">
                        <label class="form-label">Placeholder</label>
                        <input type="text" class="form-control" id="fieldPlaceholder">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="fieldIsRequired">
                            <label class="form-check-label" for="fieldIsRequired">Required</label>
                        </div>
                    </div>
                    <div class="mb-3" id="optionsContainer" style="display: none;">
                        <label class="form-label">Options (for Dropdown/Radio/Checkbox)</label>
                        <div id="optionsList">
                            <div class="input-group mb-2">
                                <input type="text" class="form-control" placeholder="Label">
                                <input type="text" class="form-control" placeholder="Value">
                                <button type="button" class="btn btn-danger remove-option">Remove</button>
                            </div>
                        </div>
                        <button type="button" class="btn btn-secondary" id="addOption">Add Option</button>
                    </div>
                    <div class="mb-3" id="customFieldsContainer" style="display: none;">
                        <label class="form-label">Parent Field</label>
                        <select class="form-control" id="parentField">
                            <option value="">Select Parent Field</option>
                        </select>
                        <label class="form-label">Parent Field Value</label>
                        <input type="text" class="form-control" id="parentFieldValue">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="saveField">Save</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const canvas = document.getElementById('canvas');
            const form = document.getElementById('formBuilder');
            const structureInput = document.getElementById('structure');
            let containers = [];

            // Drag and Drop for Sidebar Elements
            document.querySelectorAll('.draggable').forEach(item => {
                item.addEventListener('dragstart', (e) => {
                    e.dataTransfer.setData('type', item.dataset.type);
                });
            });

            // Canvas Drag-and-Drop
            canvas.addEventListener('dragover', (e) => e.preventDefault());
            canvas.addEventListener('drop', (e) => {
                e.preventDefault();
                const type = e.dataTransfer.getData('type');
                if (type === 'container') {
                    const container = {
                        id: Date.now(),
                        type: 'container',
                        label: 'New Container',
                        bgColor: '#f1f3f5',
                        borderStyle: 'solid',
                        fields: []
                    };
                    containers.push(container);
                    renderCanvas();
                    openSettingsModal(container);
                } else {
                    const container = containers[containers.length - 1] || {
                        id: Date.now(),
                        type: 'container',
                        label: 'Default Container',
                        bgColor: '#f1f3f5',
                        borderStyle: 'solid',
                        fields: []
                    };
                    const field = createField(type);
                    container.fields.push(field);
                    if (!containers.includes(container)) containers.push(container);
                    renderCanvas();
                    openSettingsModal(field);
                }
            });

            // Create Field Object
            function createField(type) {
                return {
                    id: Date.now(),
                    type,
                    name: '',
                    label: '',
                    value: '',
                    class: '',
                    placeholder: '',
                    isRequired: false,
                    options: ['select', 'radio', 'checkbox'].includes(type) ? [{ label: '', value: '' }] : [],
                    parentField: '',
                    parentFieldValue: ''
                };
            }

            // Render Canvas
            function renderCanvas() {
                canvas.innerHTML = '';
                containers.forEach(container => {
                    const containerDiv = document.createElement('div');
                    containerDiv.className = 'container-item';
                    containerDiv.dataset.id = container.id;
                    containerDiv.draggable = true;
                    containerDiv.style.backgroundColor = container.bgColor;
                    containerDiv.style.borderStyle = container.borderStyle;
                    containerDiv.innerHTML = `
                        <div class="container-header">
                            <strong>${container.label}</strong>
                            <div>
                                <button type="button" class="btn btn-sm btn-primary edit-container">Edit</button>
                                <button type="button" class="btn btn-sm btn-danger remove-container">Remove</button>
                            </div>
                        </div>
                        <div class="fields-container"></div>
                    `;
                    const fieldsContainer = containerDiv.querySelector('.fields-container');
                    fieldsContainer.addEventListener('dragover', (e) => e.preventDefault());
                    fieldsContainer.addEventListener('drop', (e) => {
                        e.preventDefault();
                        const type = e.dataTransfer.getData('type');
                        if (type && type !== 'container') {
                            const field = createField(type);
                            container.fields.push(field);
                            renderCanvas();
                            openSettingsModal(field);
                        } else {
                            const fieldId = parseInt(e.dataTransfer.getData('fieldId'));
                            const sourceContainerId = parseInt(e.dataTransfer.getData('containerId'));
                            const sourceContainer = containers.find(c => c.id === sourceContainerId);
                            const field = sourceContainer.fields.find(f => f.id === fieldId);
                            if (field && sourceContainer.id !== container.id) {
                                sourceContainer.fields = sourceContainer.fields.filter(f => f.id !== fieldId);
                                container.fields.push(field);
                                renderCanvas();
                            }
                        }
                    });

                    container.fields.forEach(field => {
                        const fieldDiv = document.createElement('div');
                        fieldDiv.className = 'field';
                        fieldDiv.dataset.id = field.id;
                        fieldDiv.dataset.containerId = container.id;
                        fieldDiv.draggable = true;
                        fieldDiv.innerHTML = `
                            <span>${field.label || field.type}</span>
                            <button type="button" class="btn btn-sm btn-primary edit-field">Edit</button>
                            <button type="button" class="btn btn-sm btn-danger remove-field">Remove</button>
                        `;
                        fieldsContainer.appendChild(fieldDiv);
                    });

                    canvas.appendChild(containerDiv);
                });

                // Container Drag-and-Drop
                document.querySelectorAll('.container-item').forEach(containerDiv => {
                    containerDiv.addEventListener('dragstart', (e) => {
                        e.dataTransfer.setData('containerId', containerDiv.dataset.id);
                        containerDiv.classList.add('dragging');
                    });
                    containerDiv.addEventListener('dragend', () => {
                        containerDiv.classList.remove('dragging');
                        reorderContainers();
                    });
                    containerDiv.addEventListener('dragover', (e) => e.preventDefault());
                    containerDiv.addEventListener('drop', (e) => {
                        e.preventDefault();
                        const draggedId = parseInt(e.dataTransfer.getData('containerId'));
                        if (draggedId && draggedId !== parseInt(containerDiv.dataset.id)) {
                            reorderContainers();
                        }
                    });
                });

                // Field Drag-and-Drop
                document.querySelectorAll('.field').forEach(fieldDiv => {
                    fieldDiv.addEventListener('dragstart', (e) => {
                        e.dataTransfer.setData('fieldId', fieldDiv.dataset.id);
                        e.dataTransfer.setData('containerId', fieldDiv.dataset.containerId);
                        fieldDiv.classList.add('dragging');
                    });
                    fieldDiv.addEventListener('dragend', () => {
                        fieldDiv.classList.remove('dragging');
                        reorderFields();
                    });
                });
            }

            // Reorder Containers
            function reorderContainers() {
                const containerDivs = Array.from(canvas.querySelectorAll('.container-item'));
                containers = containerDivs.map(div => containers.find(c => c.id === parseInt(div.dataset.id)));
            }

            // Reorder Fields
            function reorderFields() {
                containers.forEach(container => {
                    const containerDiv = canvas.querySelector(`.container-item[data-id="${container.id}"]`);
                    if (containerDiv) {
                        const fieldDivs = Array.from(containerDiv.querySelectorAll('.field'));
                        container.fields = fieldDivs.map(div => container.fields.find(f => f.id === parseInt(div.dataset.id)));
                    }
                });
            }

            // Modal Handling
            const modal = new bootstrap.Modal(document.getElementById('fieldModal'));
            let currentItem = null;

            canvas.addEventListener('click', (e) => {
                if (e.target.classList.contains('edit-container')) {
                    const id = parseInt(e.target.closest('.container-item').dataset.id);
                    currentItem = containers.find(c => c.id === id);
                    openSettingsModal(currentItem);
                } else if (e.target.classList.contains('remove-container')) {
                    const id = parseInt(e.target.closest('.container-item').dataset.id);
                    containers = containers.filter(c => c.id !== id);
                    renderCanvas();
                } else if (e.target.classList.contains('edit-field')) {
                    const id = parseInt(e.target.closest('.field').dataset.id);
                    const containerId = parseInt(e.target.closest('.container-item').dataset.id);
                    currentItem = containers.find(c => c.id === containerId).fields.find(f => f.id === id);
                    openSettingsModal(currentItem);
                } else if (e.target.classList.contains('remove-field')) {
                    const id = parseInt(e.target.closest('.field').dataset.id);
                    const containerId = parseInt(e.target.closest('.container-item').dataset.id);
                    const container = containers.find(c => c.id === containerId);
                    container.fields = container.fields.filter(f => f.id !== id);
                    renderCanvas();
                }
            });

            function openSettingsModal(item) {
                currentItem = item;
                const isContainer = item.type === 'container';
                document.getElementById('containerSettings').style.display = isContainer ? 'block' : 'none';
                document.getElementById('fieldSettings').style.display = isContainer ? 'none' : 'block';
                document.getElementById('optionsContainer').style.display = !isContainer && ['select', 'radio', 'checkbox'].includes(item.type) ? 'block' : 'none';
                document.getElementById('customFieldsContainer').style.display = !isContainer && item.type === 'custom' ? 'block' : 'none';

                if (isContainer) {
                    document.getElementById('containerLabel').value = item.label;
                    document.getElementById('containerBgColor').value = item.bgColor;
                    document.getElementById('containerBorderStyle').value = item.borderStyle;
                } else {
                    document.getElementById('fieldName').value = item.name;
                    document.getElementById('fieldLabel').value = item.label;
                    document.getElementById('fieldValue').value = item.value;
                    document.getElementById('fieldClass').value = item.class;
                    document.getElementById('fieldPlaceholder').value = item.placeholder;
                    document.getElementById('fieldIsRequired').checked = item.isRequired;

                    const parentFieldSelect = document.getElementById('parentField');
                    parentFieldSelect.innerHTML = '<option value="">Select Parent Field</option>';
                    containers.forEach(c => {
                        c.fields.filter(f => ['select', 'radio'].includes(f.type)).forEach(f => {
                            const option = document.createElement('option');
                            option.value = f.name;
                            option.textContent = f.label || f.name;
                            parentFieldSelect.appendChild(option);
                        });
                    });
                    parentFieldSelect.value = item.parentField;
                    document.getElementById('parentFieldValue').value = item.parentFieldValue;

                    const optionsList = document.getElementById('optionsList');
                    optionsList.innerHTML = '';
                    item.options.forEach(opt => {
                        const div = document.createElement('div');
                        div.className = 'input-group mb-2';
                        div.innerHTML = `
                            <input type="text" class="form-control" placeholder="Label" value="${opt.label}">
                            <input type="text" class="form-control" placeholder="Value" value="${opt.value}">
                            <button type="button" class="btn btn-danger remove-option">Remove</button>
                        `;
                        optionsList.appendChild(div);
                    });
                }
                modal.show();
            }

            document.getElementById('addOption').addEventListener('click', () => {
                const div = document.createElement('div');
                div.className = 'input-group mb-2';
                div.innerHTML = `
                    <input type="text" class="form-control" placeholder="Label">
                    <input type="text" class="form-control" placeholder="Value">
                    <button type="button" class="btn btn-danger remove-option">Remove</button>
                `;
                document.getElementById('optionsList').appendChild(div);
            });

            document.getElementById('optionsList').addEventListener('click', (e) => {
                if (e.target.classList.contains('remove-option')) {
                    e.target.parentElement.remove();
                }
            });

            document.getElementById('saveField').addEventListener('click', () => {
                if (currentItem.type === 'container') {
                    currentItem.label = document.getElementById('containerLabel').value;
                    currentItem.bgColor = document.getElementById('containerBgColor').value;
                    currentItem.borderStyle = document.getElementById('containerBorderStyle').value;
                } else {
                    currentItem.name = document.getElementById('fieldName').value;
                    currentItem.label = document.getElementById('fieldLabel').value;
                    currentItem.value = document.getElementById('fieldValue').value;
                    currentItem.class = document.getElementById('fieldClass').value;
                    currentItem.placeholder = document.getElementById('fieldPlaceholder').value;
                    currentItem.isRequired = document.getElementById('fieldIsRequired').checked;
                    currentItem.parentField = document.getElementById('parentField').value;
                    currentItem.parentFieldValue = document.getElementById('parentFieldValue').value;

                    const options = [];
                    document.querySelectorAll('#optionsList .input-group').forEach(group => {
                        const label = group.querySelector('input:nth-child(1)').value;
                        const value = group.querySelector('input:nth-child(2)').value;
                        if (label && value) {
                            options.push({ label, value });
                        }
                    });
                    currentItem.options = options;
                }
                renderCanvas();
                modal.hide();
            });

            form.addEventListener('submit', () => {
                structureInput.value = JSON.stringify({ containers });
            });
        });
    </script>
</body>
</html>