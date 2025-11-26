{{-- resources/views/partials/form-section.blade.php --}}
<div class="row">
    @foreach($fields as $field)
        @if(!$field['hidden'] && $field['editable'])
            <div class="col-md-{{ $field['component_type'] === 'textarea' ? '12' : '6' }} mb-3">
                <div class="form-group field-group" data-field-path="{{ $field['path'] }}" data-field-type="{{ $field['component_type'] }}">
                    
                    {{-- Field Label --}}
                    <label for="{{ str_replace('.', '_', $field['path']) }}" 
                           class="form-label {{ $field['required'] ? 'required' : '' }}">
                        {{ $field['title'] }}
                        @if($field['required'])
                            <span class="text-danger">*</span>
                        @endif
                    </label>
                    
                    {{-- Field Input Based on Component Type --}}
                    @switch($field['component_type'])
                        
                        {{-- SELECT DROPDOWN --}}
                        @case('select')
                            <select name="{{ $field['path'] }}" 
                                    id="{{ str_replace('.', '_', $field['path']) }}"
                                    class="form-select {{ $field['required'] ? 'required' : '' }}"
                                    {{ !empty($field['options']) && count($field['options']) > 10 ? 'data-live-search=true' : '' }}>
                                <option value="">Select {{ $field['title'] }}</option>
                                @foreach($field['options'] ?? [] as $option)
                                    <option value="{{ $option['value'] }}">{{ $option['label'] }}</option>
                                @endforeach
                            </select>
                            @break
                            
                        {{-- TEXTAREA --}}
                        @case('textarea')
                            <textarea name="{{ $field['path'] }}" 
                                      id="{{ str_replace('.', '_', $field['path']) }}"
                                      class="form-control {{ $field['required'] ? 'required' : '' }}"
                                      rows="{{ $field['rows'] ?? 4 }}"
                                      placeholder="{{ $field['placeholder'] ?? '' }}"
                                      @if(isset($field['attributes']['maxlength'])) maxlength="{{ $field['attributes']['maxlength'] }}" @endif>{{ old($field['path']) }}</textarea>
                            @break
                            
                        {{-- CHECKBOX --}}
                        @case('checkbox')
                            <div class="form-check">
                                <input type="checkbox" 
                                       name="{{ $field['path'] }}" 
                                       id="{{ str_replace('.', '_', $field['path']) }}"
                                       class="form-check-input {{ $field['required'] ? 'required' : '' }}"
                                       value="1"
                                       {{ old($field['path']) ? 'checked' : '' }}>
                                <label class="form-check-label" for="{{ str_replace('.', '_', $field['path']) }}">
                                    {{ $field['description'] ?: 'Enable ' . $field['title'] }}
                                </label>
                            </div>
                            @break
                            
                        {{-- NUMBER INPUT --}}
                        @case('number')
                            <input type="number" 
                                   name="{{ $field['path'] }}" 
                                   id="{{ str_replace('.', '_', $field['path']) }}"
                                   class="form-control {{ $field['required'] ? 'required' : '' }}"
                                   placeholder="{{ $field['placeholder'] ?? '' }}"
                                   value="{{ old($field['path']) }}"
                                   @if(isset($field['attributes']['min'])) min="{{ $field['attributes']['min'] }}" @endif
                                   @if(isset($field['attributes']['max'])) max="{{ $field['attributes']['max'] }}" @endif
                                   @if(isset($field['attributes']['step'])) step="{{ $field['attributes']['step'] }}" @endif>
                            @break
                            
                        {{-- ARRAY INPUT (Repeatable Fields) --}}
                        @case('array')
                            <div class="array-field" data-min-items="{{ $field['min_items'] ?? 1 }}" data-max-items="{{ $field['max_items'] ?? 10 }}">
                                <div class="array-items">
                                    {{-- Initial item --}}
                                    <div class="array-item border p-3 mb-2 position-relative">
                                        <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-2 remove-array-item">
                                            <i class="fas fa-times"></i>
                                        </button>
                                        
                                        @if(!empty($field['item_template']))
                                            @foreach($field['item_template'] as $subFieldName => $subField)
                                                <div class="mb-2">
                                                    <label class="form-label {{ $subField['required'] ? 'required' : '' }}">
                                                        {{ $subField['label'] }}
                                                    </label>
                                                    <input type="{{ $subField['type'] === 'select' ? 'text' : $subField['type'] }}" 
                                                           name="{{ $field['path'] }}[0][{{ $subFieldName }}]"
                                                           class="form-control">
                                                </div>
                                            @endforeach
                                        @else
                                            <input type="text" name="{{ $field['path'] }}[]" class="form-control" placeholder="Enter value">
                                        @endif
                                    </div>
                                </div>
                                
                                <button type="button" class="btn btn-sm btn-success add-array-item">
                                    <i class="fas fa-plus"></i> Add {{ $field['title'] }}
                                </button>
                            </div>
                            @break
                            
                        {{-- OBJECT INPUT (Nested Fields) --}}
                        @case('object')
                            <div class="object-field border p-3">
                                @if(!empty($field['properties']))
                                    @foreach($field['properties'] as $propName => $property)
                                        <div class="mb-2">
                                            <label class="form-label {{ $property['required'] ? 'required' : '' }}">
                                                {{ $property['label'] }}
                                            </label>
                                            <input type="{{ $property['type'] }}" 
                                                   name="{{ $field['path'] }}[{{ $propName }}]"
                                                   class="form-control">
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                            @break
                            
                        {{-- DEFAULT TEXT INPUT --}}
                        @default
                            <input type="{{ $field['component_type'] }}" 
                                   name="{{ $field['path'] }}" 
                                   id="{{ str_replace('.', '_', $field['path']) }}"
                                   class="form-control {{ $field['required'] ? 'required' : '' }}"
                                   placeholder="{{ $field['placeholder'] ?? '' }}"
                                   value="{{ old($field['path']) }}"
                                   @if(isset($field['attributes']['minlength'])) minlength="{{ $field['attributes']['minlength'] }}" @endif
                                   @if(isset($field['attributes']['maxlength'])) maxlength="{{ $field['attributes']['maxlength'] }}" @endif
                                   @if(isset($field['attributes']['pattern'])) pattern="{{ $field['attributes']['pattern'] }}" @endif>
                    @endswitch
                    
                    {{-- Field Description/Help Text --}}
                    @if($field['description'])
                        <div class="form-text text-muted">
                            {{ $field['description'] }}
                        </div>
                    @endif
                    
                    {{-- Examples --}}
                    @if(!empty($field['examples']))
                        <div class="form-text text-info">
                            <small><strong>Example:</strong> {{ is_array($field['examples'][0]) ? json_encode($field['examples'][0]) : $field['examples'][0] }}</small>
                        </div>
                    @endif
                    
                    {{-- Validation Error Display --}}
                    <div class="invalid-feedback" id="error-{{ str_replace('.', '_', $field['path']) }}"></div>
                </div>
            </div>
        @endif
    @endforeach
</div>

{{-- JavaScript for Dynamic Form Behavior --}}
<script>
// Form rendering and interaction JavaScript
$(document).ready(function() {
    // Toggle section visibility
    $('.toggle-section').on('click', function() {
        const sectionContent = $(this).closest('.form-section').find('.section-content');
        const icon = $(this).find('i');
        
        sectionContent.slideToggle();
        icon.toggleClass('fa-chevron-down fa-chevron-up');
    });
    
    // Array field management
    $('.add-array-item').on('click', function() {
        const arrayField = $(this).closest('.array-field');
        const arrayItems = arrayField.find('.array-items');
        const maxItems = parseInt(arrayField.data('max-items'));
        const currentItems = arrayItems.find('.array-item').length;
        
        if (currentItems < maxItems) {
            const firstItem = arrayItems.find('.array-item').first();
            const newItem = firstItem.clone();
            
            // Update field names with new index
            newItem.find('input, select, textarea').each(function() {
                const name = $(this).attr('name');
                if (name) {
                    const newName = name.replace(/\[(\d+)\]/, `[${currentItems}]`);
                    $(this).attr('name', newName).val('');
                }
            });
            
            arrayItems.append(newItem);
        }
    });
    
    // Remove array item
    $(document).on('click', '.remove-array-item', function() {
        const arrayField = $(this).closest('.array-field');
        const minItems = parseInt(arrayField.data('min-items'));
        const currentItems = arrayField.find('.array-item').length;
        
        if (currentItems > minItems) {
            $(this).closest('.array-item').remove();
        }
    });
    
    // Form submission with AJAX
    $('#{{ $form_id ?? "dynamic-form" }}').on('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const submitBtn = $(this).find('button[type="submit"]');
        
        // Show loading state
        submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Saving...');
        
        // Clear previous errors
        $('.invalid-feedback').text('');
        $('.is-invalid').removeClass('is-invalid');
        
        $.ajax({
            url: '/submit-dynamic-form',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    showAlert('success', 'Form submitted successfully!');
                } else {
                    showAlert('error', 'Something went wrong!');
                }
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    // Validation errors
                    const errors = xhr.responseJSON.errors;
                    
                    Object.keys(errors).forEach(function(fieldName) {
                        const fieldId = fieldName.replace(/\./g, '_');
                        const errorElement = $(`#error-${fieldId}`);
                        const fieldElement = $(`#${fieldId}`);
                        
                        errorElement.text(errors[fieldName][0]);
                        fieldElement.addClass('is-invalid');
                    });
                }
            },
            complete: function() {
                // Restore button state
                submitBtn.prop('disabled', false).html('<i class="fas fa-save"></i> Save Form');
            }
        });
    });
});

// Utility functions
function resetForm() {
    $('#{{ $form_id ?? "dynamic-form" }}')[0].reset();
    $('.invalid-feedback').text('');
    $('.is-invalid').removeClass('is-invalid');
}

function previewData() {
    const formData = new FormData($('#{{ $form_id ?? "dynamic-form" }}')[0]);
    const data = {};
    
    for (let [key, value] of formData.entries()) {
        data[key] = value;
    }
    
    console.log('Form Data:', data);
    // You can also show this in a modal or send to preview endpoint
}

function showAlert(type, message) {
    // Implement your preferred alert system (toastr, sweetalert, etc.)
    alert(message);
}
</script>

{{-- CSS for better styling --}}
<style>
.dynamic-form {
    max-width: 1200px;
    margin: 0 auto;
}

.form-section {
    margin-bottom: 2rem;
    border: 1px solid #dee2e6;
    border-radius: 0.375rem;
    overflow: hidden;
}

.section-header {
    background-color: #f8f9fa;
    padding: 1rem;
    display: flex;
    justify-content: between;
    align-items: center;
    border-bottom: 1px solid #dee2e6;
}

.section-title {
    margin: 0;
    color: #495057;
}

.section-content {
    padding: 1.5rem;
}

.required::after {
    content: " *";
    color: #dc3545;
}

.array-field {
    border: 1px dashed #ced4da;
    padding: 1rem;
    border-radius: 0.375rem;
}

.array-item {
    background-color: #f8f9fa;
    border-radius: 0.375rem;
}

.object-field {
    background-color: #f8f9fa;
    border-radius: 0.375rem;
}

.form-actions {
    text-align: center;
    padding: 2rem 0;
    border-top: 1px solid #dee2e6;
    margin-top: 2rem;
}

.form-actions .btn {
    margin: 0 0.5rem;
}
</style>