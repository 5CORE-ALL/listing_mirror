{{-- resources/views/partials/dynamic-form.blade.php --}}
<form id="{{ $form_id ?? 'dynamic-form' }}" class="dynamic-form" data-validation-rules="{{ json_encode($validation_rules) }}">
    @csrf
    
    <div class="form-container">
        @foreach($sections as $sectionName => $fields)
            <div class="form-section" data-section="{{ $sectionName }}">
                <div class="section-header">
                    <h3 class="section-title">
                        {{ ucfirst(str_replace(['_', '-'], ' ', $sectionName)) }}
                    </h3>
                    <button type="button" class="btn btn-sm btn-outline-secondary toggle-section">
                        <i class="fas fa-chevron-down"></i>
                    </button>
                </div>
                
                <div class="section-content">
                    @include('partials.form-section', [
                        'sectionName' => $sectionName,
                        'fields' => $fields,
                        'components' => $components
                    ])
                </div>
            </div>
        @endforeach
    </div>
    
    <div class="form-actions">
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i> Save Form
        </button>
        <button type="button" class="btn btn-secondary" onclick="resetForm()">
            <i class="fas fa-undo"></i> Reset
        </button>
        <button type="button" class="btn btn-info" onclick="previewData()">
            <i class="fas fa-eye"></i> Preview Data
        </button>
    </div>
</form>

