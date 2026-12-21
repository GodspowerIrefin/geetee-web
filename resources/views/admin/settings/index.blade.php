@extends('layouts.admin')

@section('title', 'Settings Management')

@push('styles')
<style>
    .settings-page {
        background: #f8f9fa;
    }
    
    .settings-card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        overflow: hidden;
    }
    
    .settings-header {
        background: linear-gradient(135deg, #2678a1 0%, #3a8bc4 100%);
        color: white;
        padding: 1.5rem 2rem;
        border: none;
    }
    
    .nav-tabs {
        border-bottom: 2px solid #e9ecef;
        background: white;
        padding: 0 2rem;
    }
    
    .nav-tabs .nav-link {
        border: none;
        border-radius: 0;
        color: #6c757d;
        font-weight: 500;
        padding: 1rem 1.5rem;
        transition: all 0.3s ease;
    }
    
    .nav-tabs .nav-link.active {
        color: #2678a1;
        background: white;
        border-bottom: 3px solid #2678a1;
    }
    
    .nav-tabs .nav-link:hover {
        color: #2678a1;
        background: #f8f9fa;
    }
    
    .tab-content {
        padding: 2rem;
        background: white;
    }
    
    .form-group {
        margin-bottom: 1.5rem;
    }
    
    .form-group label {
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 0.5rem;
    }
    
    .form-control {
        border: 2px solid #e9ecef;
        border-radius: 8px;
        padding: 0.75rem 1rem;
        transition: all 0.3s ease;
    }
    
    .form-control:focus {
        border-color: #2678a1;
        box-shadow: 0 0 0 0.2rem rgba(38, 120, 161, 0.25);
    }
    
    .badge {
        font-size: 0.75rem;
        padding: 0.35em 0.65em;
    }
    
    .settings-actions {
        background: #f8f9fa;
        padding: 1.5rem 2rem;
        border-top: 1px solid #e9ecef;
    }
    
    .btn-group .btn {
        margin-right: 0.5rem;
    }
    
    .alert-info {
        background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
        border: none;
        border-left: 4px solid #2196f3;
        border-radius: 8px;
    }
    
    .settings-form .form-group {
        margin-bottom: 1.5rem;
        padding: 1.25rem;
        background: #ffffff;
        border-radius: 8px;
        border: 2px solid #e9ecef;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }
    
    .settings-form .form-label {
        font-weight: 700;
        color: #212529;
        margin-bottom: 0.75rem;
        font-size: 1rem;
    }
    
    .settings-form .form-control, 
    .settings-form .form-select {
        border: 2px solid #ced4da;
        border-radius: 6px;
        padding: 0.875rem;
        transition: all 0.3s ease;
        background-color: #ffffff;
        color: #212529;
        font-size: 0.95rem;
    }
    
    .settings-form .form-control:focus, 
    .settings-form .form-select:focus {
        border-color: #2678a1;
        box-shadow: 0 0 0 0.25rem rgba(38, 120, 161, 0.15);
        background-color: #ffffff;
    }
    
    .settings-form .form-control::placeholder {
        color: #6c757d;
        opacity: 0.8;
    }
    
    .settings-group-header {
        background: linear-gradient(135deg, #2678a1 0%, #3a8bc4 100%);
        color: white;
        padding: 1rem 1.5rem;
        margin: 2rem 0 1rem 0;
        border-radius: 8px;
        font-weight: 600;
        font-size: 1.1rem;
    }
    
    .settings-group-header:first-child {
        margin-top: 0;
    }
    
    .alert {
        border-radius: 8px;
        border: none;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    .alert-success {
        background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
        color: #155724;
    }
    
    .alert-danger {
         background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
         color: #721c24;
     }
     
     .alert-info {
         background: linear-gradient(135deg, #d1ecf1 0%, #bee5eb 100%);
         color: #0c5460;
         border: 1px solid #b6d4d9;
     }
     
     .settings-actions {
          background: #f8f9fa;
          padding: 1.5rem;
          margin-top: 2rem;
          border-radius: 8px;
          border-top: 3px solid #2678a1;
      }
      
      /* Responsive Design for Settings */
      @media (max-width: 768px) {
          .nav-tabs {
              flex-direction: column;
              border-bottom: none;
          }
          .nav-tabs .nav-link {
              border-radius: 6px;
              margin-bottom: 0.25rem;
              text-align: center;
          }
          .settings-form .form-group {
              padding: 0.75rem;
          }
          .settings-actions {
              padding: 1rem;
          }
          .settings-actions .d-flex {
              flex-direction: column;
              gap: 1rem;
          }
          .btn-group-header {
              flex-direction: column;
              gap: 0.5rem;
          }
          .btn-group-header .btn {
              width: 100%;
          }
      }
      
      @media (max-width: 576px) {
          .card-header h4 {
              font-size: 1.1rem;
          }
          .settings-form .form-group {
              padding: 0.5rem;
              margin-bottom: 1rem;
          }
          .btn-lg {
              padding: 0.75rem 1.5rem;
              font-size: 1rem;
          }
      }
  </style>
@endpush

@section('content')
<div class="container-fluid settings-page">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="card settings-card">
                <div class="card-header settings-header d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="mb-1">Settings Management</h4>
                        <p class="mb-0 text-white">Configure your application settings</p>
                    </div>
                    <div class="d-flex gap-2 btn-group-header">
                        <button type="button" class="btn btn-secondary" onclick="clearCache()">
                            <i class="fas fa-trash-alt me-2"></i>
                            Clear Cache
                        </button>
                        <button type="button" class="btn btn-info" onclick="initializeDefaults()">
                            <i class="fas fa-cog me-2"></i>
                            Initialize Defaults
                        </button>
                        <button type="button" class="btn btn-success" onclick="exportSettings()">
                            <i class="fas fa-download me-2"></i>
                            Export
                        </button>
                        <button type="button" class="btn btn-warning" onclick="importSettings()">
                            <i class="fas fa-upload me-2"></i>
                            Import
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Feedback Messages at Top -->
                    {{-- Top Alerts --}}
                    @include('components.admin.alerts')

                    <form id="settingsForm" method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
                        @csrf
                        
                        <!-- Settings grouped into vertical tabs -->
                        <div class="settings-form">
                            <div class="row">
                                <div class="col-md-3 mb-3 mb-md-0">
                                    <ul class="nav flex-column nav-pills" id="settingsGroupsNav" role="tablist" aria-orientation="vertical">
                                        @foreach($groups as $groupKey => $groupLabel)
                                            <li class="nav-item" role="presentation">
                                                <a class="nav-link {{ $loop->first ? 'active' : '' }}" id="tab-{{ $groupKey }}" data-bs-toggle="pill" href="#group-{{ $groupKey }}" role="tab" aria-controls="group-{{ $groupKey }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}">
                                                    {{ $groupLabel }}
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                                <div class="col-md-9">
                                    @php $settingsByGroup = $settings->groupBy('group'); @endphp
                                    <div class="tab-content" id="settingsGroupsContent">
                                        @foreach($groups as $groupKey => $groupLabel)
                                            <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="group-{{ $groupKey }}" role="tabpanel" aria-labelledby="tab-{{ $groupKey }}">
                                                <div class="row">
                                                    @if(($settingsByGroup->get($groupKey) ?? collect())->count() > 0)
                                                        @foreach($settingsByGroup->get($groupKey) as $setting)
                                                            <div class="col-lg-6 col-md-12">
                                                                <div class="form-group">
                                                                    <label for="setting_{{ $setting->key }}" class="form-label">
                                                                        {{ ucwords(str_replace('_', ' ', $setting->key)) }}
                                                                        @if($setting->is_public)
                                                                            <span class="badge bg-info ms-1" title="Public setting">Public</span>
                                                                        @endif
                                                                    </label>
                                                                    @if($setting->description)
                                                                        <small class="form-text text-muted d-block mb-2">{{ $setting->description }}</small>
                                                                    @endif
                                                                    @switch($setting->type)
                                                                        @case('textarea')
                                                                            @php
                                                                                $isRich = in_array($setting->key, ['payment_instructions', 'payment_bank_address'])
                                                                                    || \Illuminate\Support\Str::endsWith($setting->key, '_content');
                                                                            @endphp
                                                                            @if($isRich)
                                                                                <textarea name="settings[{{ $setting->key }}]" id="setting_{{ $setting->key }}" class="form-control rich-text-editor" rows="5" placeholder="Enter {{ strtolower(str_replace('_', ' ', $setting->key)) }}">{{ old('settings.' . $setting->key, $setting->value) }}</textarea>
                                                                            @else
                                                                                <textarea name="settings[{{ $setting->key }}]" id="setting_{{ $setting->key }}" class="form-control" rows="3" placeholder="Enter {{ strtolower(str_replace('_', ' ', $setting->key)) }}">{{ old('settings.' . $setting->key, $setting->value) }}</textarea>
                                                                            @endif
                                                                            @break
                                                                        @case('boolean')
                                                                            <div class="custom-control custom-switch">
                                                                                <input type="checkbox" class="custom-control-input" id="setting_{{ $setting->key }}" name="settings[{{ $setting->key }}]" value="1" {{ old('settings.' . $setting->key, $setting->value) ? 'checked' : '' }}>
                                                                                <label class="custom-control-label" for="setting_{{ $setting->key }}">{{ $setting->value ? 'Enabled' : 'Disabled' }}</label>
                                                                            </div>
                                                                            @break
                                                                        @case('color')
                                                                            <div class="input-group">
                                                                                <input type="color" name="settings[{{ $setting->key }}]" id="setting_{{ $setting->key }}" class="form-control form-control-color" value="{{ old('settings.' . $setting->key, $setting->value ?: '#000000') }}" style="width: 60px;">
                                                                                <input type="text" class="form-control ms-2" value="{{ old('settings.' . $setting->key, $setting->value) }}" readonly>
                                                                            </div>
                                                                            @break
                                                                        @case('email')
                                                                            <input type="email" name="settings[{{ $setting->key }}]" id="setting_{{ $setting->key }}" class="form-control" value="{{ old('settings.' . $setting->key, $setting->value) }}" placeholder="Enter email address">
                                                                            @break
                                                                        @case('url')
                                                                            <input type="url" name="settings[{{ $setting->key }}]" id="setting_{{ $setting->key }}" class="form-control" value="{{ old('settings.' . $setting->key, $setting->value) }}" placeholder="https://example.com">
                                                                            @break
                                                                        @case('integer')
                                                                            <input type="number" name="settings[{{ $setting->key }}]" id="setting_{{ $setting->key }}" class="form-control" value="{{ old('settings.' . $setting->key, $setting->value) }}" placeholder="Enter number">
                                                                            @break
                                                                        @case('password')
                                                                            <div class="input-group">
                                                                                <input type="password" name="settings[{{ $setting->key }}]" id="setting_{{ $setting->key }}" class="form-control" value="{{ old('settings.' . $setting->key, $setting->value) }}" placeholder="Enter password">
                                                                                <div class="input-group-append">
                                                                                    <button class="btn btn-secondary" type="button" onclick="togglePassword('setting_{{ $setting->key }}')">
                                                                                        <i class="fas fa-eye"></i>
                                                                                    </button>
                                                                                </div>
                                                                            </div>
                                                                            @break
                                                                        @case('file')
                                                                            <div class="file-upload-container">
                                                                                <input type="file" name="settings[{{ $setting->key }}]" id="setting_{{ $setting->key }}" class="form-control" accept="image/*" onchange="previewImage(this, 'preview_{{ $setting->key }}')">
                                                                                @if($setting->value)
                                                                                    <div class="current-image mt-2">
                                                                                        <small class="text-muted">Current:</small>
                                                                                        <img src="{{ asset('storage/' . $setting->value) }}" alt="Current {{ $setting->key }}" class="img-thumbnail" style="max-width: 100px; max-height: 100px;">
                                                                                    </div>
                                                                                @endif
                                                                                <div id="preview_{{ $setting->key }}" class="image-preview mt-2" style="display: none;">
                                                                                    <small class="text-muted">Preview:</small><br>
                                                                                    <img class="img-thumbnail" style="max-width: 100px; max-height: 100px;">
                                                                                </div>
                                                                            </div>
                                                                            @break
                                                                        @case('timezone')
                                                                            <select name="settings[{{ $setting->key }}]" id="setting_{{ $setting->key }}" class="form-control">
                                                                                @php
                                                                                    $timezones = timezone_identifiers_list();
                                                                                    $currentValue = old('settings.' . $setting->key, $setting->value);
                                                                                @endphp
                                                                                @foreach($timezones as $timezone)
                                                                                    <option value="{{ $timezone }}" {{ $currentValue === $timezone ? 'selected' : '' }}>{{ $timezone }}</option>
                                                                                @endforeach
                                                                            </select>
                                                                            @break
                                                                        @case('array')
                                                                            @php
                                                                                $initialArray = is_array($setting->value) ? $setting->value : (json_decode($setting->value, true) ?? []);
                                                                            @endphp
                                                                            <div class="array-repeater" id="array_{{ $setting->key }}" data-key="{{ $setting->key }}" data-initial='@json($initialArray)'>
                                                                                <div class="array-items mb-2"></div>
                                                                                <button type="button" class="btn btn-sm btn-outline-primary" onclick="addArrayItem('{{ $setting->key }}')">
                                                                                    <i class="fas fa-plus me-1"></i> Add Item
                                                                                </button>
                                                                            </div>
                                                                            @break
                                                                        @case('json')
                                                                            @php
                                                                                $initialJson = is_array($setting->value) ? $setting->value : (json_decode($setting->value, true) ?? []);
                                                                                $rawJson = is_array($setting->value) ? json_encode($setting->value, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) : ($setting->value ?: '{}');
                                                                            @endphp
                                                                            <div class="json-editor" id="json_{{ $setting->key }}" data-key="{{ $setting->key }}" data-initial='@json($initialJson)'>
                                                                                <div class="d-flex gap-2 mb-2">
                                                                                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="toggleJsonMode('{{ $setting->key }}', 'kv')">Key-Value</button>
                                                                                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="toggleJsonMode('{{ $setting->key }}', 'raw')">Raw JSON</button>
                                                                                    <button type="button" class="btn btn-sm btn-outline-success" onclick="formatRawJson('{{ $setting->key }}')">Format</button>
                                                                                </div>
                                                                                <div class="json-kv" style="display:none">
                                                                                    <div class="json-pairs mb-2"></div>
                                                                                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="addJsonPair('{{ $setting->key }}')">
                                                                                        <i class="fas fa-plus me-1"></i> Add Row
                                                                                    </button>
                                                                                </div>
                                                                                <div class="json-raw">
                                                                                    <textarea class="form-control json-textarea" rows="5" placeholder="Enter valid JSON">{{ old('settings.' . $setting->key, $rawJson) }}</textarea>
                                                                                </div>
                                                                                <input type="hidden" name="settings[{{ $setting->key }}]" class="json-hidden">
                                                                            </div>
                                                                            @break
                                                                        @default
                                                                            <input type="text" name="settings[{{ $setting->key }}]" id="setting_{{ $setting->key }}" class="form-control" value="{{ old('settings.' . $setting->key, $setting->value) }}" placeholder="Enter {{ strtolower(str_replace('_', ' ', $setting->key)) }}">
                                                                    @endswitch
                                                                    @error('settings.' . $setting->key)
                                                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                                                    @enderror
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    @else
                                                        <div class="col-12">
                                                            <div class="alert alert-info">No settings found in this group.</div>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Bottom Alerts (before save buttons) --}}
                        <div class="mb-3">
                            @include('components.admin.alerts')
                        </div>

                        <!-- Submit Actions -->
                        <div class="settings-actions">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <button type="button" class="btn btn-secondary" onclick="resetForm()">
                                        <i class="fas fa-undo me-2"></i>Reset
                                    </button>
                                </div>
                                <div>
                                    <button type="submit" class="btn btn-primary btn-lg px-4" id="saveButton">
                                        <i class="fas fa-save me-2"></i>Save All Settings
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Import Modal -->
<div class="modal fade" id="importModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Import Settings</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <form method="POST" action="{{ route('admin.settings.import') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="settings_file">Select Settings File (JSON)</label>
                        <input type="file" class="form-control-file" id="settings_file" name="settings_file" accept=".json" required>
                        <small class="form-text text-muted">Upload a JSON file containing settings data.</small>
                    </div>
                    <div class="alert alert-warning">
                        <strong>Warning:</strong> Importing settings will overwrite existing values with the same keys.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-upload"></i> Import Settings
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.nav-tabs .nav-link {
    border-radius: 0.25rem 0.25rem 0 0;
}

.nav-tabs .nav-link.active {
    background-color: #f8f9fa;
    border-color: #dee2e6 #dee2e6 #f8f9fa;
}

.tab-content {
    background-color: #f8f9fa;
    border: 1px solid #dee2e6;
    border-top: none;
    padding: 1rem;
    border-radius: 0 0 0.25rem 0.25rem;
}

.form-control-color {
    height: 38px;
    padding: 0.375rem 0.75rem;
}

.custom-control-label::before {
    border-radius: 1rem;
}

.custom-control-label::after {
    border-radius: 1rem;
}

.badge {
    font-size: 0.7rem;
}

/* Contenteditable placeholder styling for JSON KV editor */
.json-editable[contenteditable="true"]:empty:before {
    content: attr(data-placeholder);
    color: #9aa0a6;
}
.json-editable {
    min-height: 38px;
    white-space: pre-wrap;
    word-break: break-word;
}

.alert {
    border-radius: 0.375rem;
}

.btn-group .btn {
    border-radius: 0.375rem;
}

.btn-group .btn:not(:last-child) {
    margin-right: 0.25rem;
}
</style>
@endpush

@push('scripts')
<script>
// Toggle password visibility
function togglePassword(fieldId) {
    const field = document.getElementById(fieldId);
    const icon = field.nextElementSibling.querySelector('i');
    
    if (field.type === 'password') {
        field.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        field.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

// Color picker sync
document.addEventListener('DOMContentLoaded', function() {
    const colorInputs = document.querySelectorAll('input[type="color"]');
    colorInputs.forEach(function(colorInput) {
        const textInput = colorInput.nextElementSibling;
        
        colorInput.addEventListener('change', function() {
            textInput.value = this.value;
        });
        
        textInput.addEventListener('input', function() {
            if (/^#[0-9A-F]{6}$/i.test(this.value)) {
                colorInput.value = this.value;
            }
        });
    });
    
    // Switch label updates
    const switches = document.querySelectorAll('.custom-control-input[type="checkbox"]');
    switches.forEach(function(switchInput) {
        const label = switchInput.nextElementSibling;
        
        switchInput.addEventListener('change', function() {
            label.textContent = this.checked ? 'Enabled' : 'Disabled';
        });
    });
});

// Clear cache
function clearCache() {
    if (confirm('Are you sure you want to clear the settings cache?')) {
        fetch('{{ route("admin.settings.clear-cache") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Cache cleared successfully!');
            } else {
                alert('Failed to clear cache.');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while clearing cache.');
        });
    }
}

// Initialize defaults
function initializeDefaults() {
    if (confirm('This will create default settings if they don\'t exist. Continue?')) {
        fetch('{{ route("admin.settings.initialize-defaults") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Default settings initialized successfully!');
                location.reload();
            } else {
                alert('Failed to initialize default settings.');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while initializing defaults.');
        });
    }
}

// Export settings
function exportSettings() {
    window.open('{{ route("admin.settings.export") }}', '_blank');
}

// Reset form
function resetForm() {
    if (confirm('Are you sure you want to reset all changes?')) {
        document.getElementById('settingsForm').reset();
        
        // Reset switch labels
        const switches = document.querySelectorAll('.custom-control-input[type="checkbox"]');
        switches.forEach(function(switchInput) {
            const label = switchInput.nextElementSibling;
            label.textContent = switchInput.checked ? 'Enabled' : 'Disabled';
        });
        
        // Reset color inputs
        const colorInputs = document.querySelectorAll('input[type="color"]');
        colorInputs.forEach(function(colorInput) {
            const textInput = colorInput.nextElementSibling;
            textInput.value = colorInput.value;
        });
    }
}

// Image preview functionality
function previewImage(input, previewId) {
    const previewContainer = document.getElementById(previewId);
    const previewImg = previewContainer.querySelector('img');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            previewImg.src = e.target.result;
            previewContainer.style.display = 'block';
        };
        
        reader.readAsDataURL(input.files[0]);
    } else {
        previewContainer.style.display = 'none';
    }
}

// Form submission with loading state and image update
document.getElementById('settingsForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const form = this;
    const submitBtn = form.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    
    if (window.Swal) {
        Swal.fire({
            title: 'Saving settings...',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
    }

    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
    submitBtn.disabled = true;
    
    // Before building FormData, sync CKEditor data back into the form
    try {
        const richTextAreas = form.querySelectorAll('.rich-text-editor');
        window._ckEditors = window._ckEditors || {};
        richTextAreas.forEach(function(textarea) {
            const name = textarea.getAttribute('name');
            const editorInstance = window._ckEditors[name];
            if (editorInstance) {
                // Update FormData with editor content
                // We will set it after creating FormData as well for safety
                textarea.value = editorInstance.getData();
            }
        });
    } catch (err) {
        console.warn('Rich text sync warning:', err);
    }

    // Prepare JSON hidden values from editors before FormData
    try {
        const jsonEditors = document.querySelectorAll('.json-editor');
        jsonEditors.forEach(ed => {
            const kv = ed.querySelector('.json-kv');
            const hidden = ed.querySelector('.json-hidden');
            if (!hidden) return;
            if (kv && kv.style.display !== 'none') {
                const obj = {};
                ed.querySelectorAll('.json-pairs .row').forEach(row => {
                    const kEl = row.querySelector('.json-key-edit');
                    const vEl = row.querySelector('.json-value-edit');
                    const k = (kEl?.textContent || '').trim();
                    const vraw = (vEl?.textContent || '');
                    if (k) {
                        let v = vraw;
                        try {
                            if (/^\s*[\[{]/.test(vraw)) {
                                v = JSON.parse(vraw);
                            }
                        } catch (err) {
                            v = vraw;
                        }
                        obj[k] = v;
                    }
                });
                hidden.value = JSON.stringify(obj);
            } else {
                const ta = ed.querySelector('.json-textarea');
                hidden.value = ta ? ta.value : '{}';
            }
        });
    } catch (err) {
        console.warn('JSON editor sync warning:', err);
    }

    // Create FormData for file uploads
    const formData = new FormData(form);

    // Also explicitly set CKEditor data into FormData, ensuring correct values
    try {
        const richTextAreas = form.querySelectorAll('.rich-text-editor');
        window._ckEditors = window._ckEditors || {};
        richTextAreas.forEach(function(textarea) {
            const name = textarea.getAttribute('name');
            const editorInstance = window._ckEditors[name];
            if (editorInstance) {
                formData.set(name, editorInstance.getData());
            }
        });
    } catch (err) {
        console.warn('FormData set warning:', err);
    }
    
    fetch(form.action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update current images for file uploads
            const fileInputs = form.querySelectorAll('input[type="file"]');
            fileInputs.forEach(input => {
                if (input.files && input.files[0]) {
                    const settingKey = input.name.match(/settings\[(.+)\]/)[1];
                    const currentImageDiv = input.parentElement.querySelector('.current-image');
                    const previewDiv = document.getElementById('preview_' + settingKey);
                    
                    if (currentImageDiv) {
                        const currentImg = currentImageDiv.querySelector('img');
                        const previewImg = previewDiv.querySelector('img');
                        
                        // Update current image with the preview
                        if (previewImg && previewImg.src) {
                            currentImg.src = previewImg.src;
                            currentImageDiv.style.display = 'block';
                        }
                    } else {
                        // Create new current image display if it doesn't exist
                        const previewImg = previewDiv.querySelector('img');
                        if (previewImg && previewImg.src) {
                            const newCurrentDiv = document.createElement('div');
                            newCurrentDiv.className = 'current-image mt-2';
                            newCurrentDiv.innerHTML = `
                                <small class="text-muted">Current:</small>
                                <img src="${previewImg.src}" alt="Current ${settingKey}" class="img-thumbnail" style="max-width: 100px; max-height: 100px;">
                            `;
                            input.parentElement.insertBefore(newCurrentDiv, previewDiv);
                        }
                    }
                    
                    // Hide preview and clear file input
                    previewDiv.style.display = 'none';
                    input.value = '';
                }
            });
            
            if (window.Swal) {
                Swal.fire({
                    icon: 'success',
                    title: 'Settings saved successfully!',
                    timer: 2000,
                    showConfirmButton: false
                });
            }
        } else {
            if (window.Swal) {
                Swal.fire({
                    icon: 'error',
                    title: 'Failed to save settings',
                    text: (data && data.message) ? data.message : 'Please try again.'
                });
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        if (window.Swal) {
            Swal.fire({
                icon: 'error',
                title: 'Save failed',
                text: 'An unexpected error occurred.'
            });
        } else {
            // Fallback to normal form submission
            form.submit();
        }
    })
    .finally(() => {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    });
});

// Initialize CKEditor for rich text fields
document.addEventListener('DOMContentLoaded', function() {
    const richTextEditors = document.querySelectorAll('.rich-text-editor');
    
    richTextEditors.forEach(function(editorEl) {
        ClassicEditor
            .create(editorEl, {
                toolbar: {
                    items: [
                        'heading', '|',
                        'bold', 'italic', 'link', '|',
                        'bulletedList', 'numberedList', '|',
                        'outdent', 'indent', '|',
                        'blockQuote', '|',
                        'undo', 'redo'
                    ]
                },
                heading: {
                    options: [
                        { model: 'paragraph', title: 'Paragraph', class: 'ck-heading_paragraph' },
                        { model: 'heading1', view: 'h1', title: 'Heading 1', class: 'ck-heading_heading1' },
                        { model: 'heading2', view: 'h2', title: 'Heading 2', class: 'ck-heading_heading2' },
                        { model: 'heading3', view: 'h3', title: 'Heading 3', class: 'ck-heading_heading3' }
                    ]
                }
            })
            .then(instance => {
                // Store instances keyed by the textarea's name for submission syncing
                window._ckEditors = window._ckEditors || {};
                if (editorEl && editorEl.name) {
                    window._ckEditors[editorEl.name] = instance;
                }
            })
            .catch(error => {
                console.error('CKEditor initialization error:', error);
            });
    });
});

// Array repeater helpers
function addArrayItem(key, value = '') {
    const container = document.getElementById('array_' + key);
    if (!container) return;
    const items = container.querySelector('.array-items');
    const row = document.createElement('div');
    row.className = 'input-group mb-2';
    row.innerHTML = `
        <input type="text" class="form-control" name="settings[${key}][]" value="${String(value).replace(/"/g, '&quot;')}">
        <button type="button" class="btn btn-outline-danger" onclick="this.parentElement.remove()"><i class="fas fa-trash"></i></button>
    `;
    items.appendChild(row);
}

// JSON editor helpers
function toggleJsonMode(key, mode) {
    const editor = document.getElementById('json_' + key);
    if (!editor) return;
    const kv = editor.querySelector('.json-kv');
    const raw = editor.querySelector('.json-raw');
    if (mode === 'kv') {
        kv.style.display = '';
        raw.style.display = 'none';
    } else {
        kv.style.display = 'none';
        raw.style.display = '';
    }
}

function addJsonPair(key, k = '', v = '') {
    const editor = document.getElementById('json_' + key);
    if (!editor) return;
    const pairs = editor.querySelector('.json-pairs');
    const row = document.createElement('div');
    row.className = 'row g-2 align-items-center mb-2';
    row.innerHTML = `
        <div class="col-4">
            <div class="json-editable json-key-edit form-control" contenteditable="true" data-placeholder="Key">${String(k).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;')}</div>
        </div>
        <div class="col-7">
            <div class="json-editable json-value-edit form-control" contenteditable="true" data-placeholder="Value">${String(v).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;')}</div>
        </div>
        <div class="col-1 text-end">
            <button type="button" class="btn btn-outline-danger" onclick="this.closest('.row').remove()"><i class="fas fa-trash"></i></button>
        </div>
    `;
    pairs.appendChild(row);
}

function formatRawJson(key) {
    const editor = document.getElementById('json_' + key);
    if (!editor) return;
    const ta = editor.querySelector('.json-textarea');
    if (!ta) return;
    try {
        const parsed = JSON.parse(ta.value || '{}');
        ta.value = JSON.stringify(parsed, null, 2);
    } catch (e) {
        alert('Invalid JSON for ' + key);
    }
}

// Initialize array repeaters and JSON editors after DOM ready
document.addEventListener('DOMContentLoaded', function() {
    // Arrays
    document.querySelectorAll('.array-repeater').forEach(rep => {
        const key = rep.getAttribute('data-key');
        try {
            const initial = JSON.parse(rep.getAttribute('data-initial') || '[]');
            if (Array.isArray(initial) && initial.length) {
                initial.forEach(val => addArrayItem(key, val));
            } else {
                addArrayItem(key, '');
            }
        } catch (e) {
            addArrayItem(key, '');
        }
    });

    // JSON
    document.querySelectorAll('.json-editor').forEach(ed => {
        const key = ed.getAttribute('data-key');
        try {
            const initial = JSON.parse(ed.getAttribute('data-initial') || '{}');
            const entries = Object.entries(initial);
            if (entries.length) {
                toggleJsonMode(key, 'kv');
                entries.forEach(([k, v]) => addJsonPair(key, k, typeof v === 'string' ? v : JSON.stringify(v)));
            } else {
                toggleJsonMode(key, 'raw');
            }
        } catch (e) {
            toggleJsonMode(key, 'raw');
        }
    });
});
</script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.ckeditor.com/ckeditor5/35.3.2/classic/ckeditor.js"></script>
@endpush
