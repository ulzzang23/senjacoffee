@extends('admin.layouts.app')

@section('title', 'Edit FAQ')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/admin-loading.css') }}">
@endsection

@section('content')
<!-- Content Header (Page header) -->
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Edit FAQ</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.faq.index') }}">FAQ</a></li>
                    <li class="breadcrumb-item active">Edit</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<!-- Main content -->
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Edit FAQ</h3>
                    </div>
                    <form action="{{ route('admin.faq.update', $faq) }}" method="POST" data-custom-validation="true">
                        @csrf
                        @method('PUT')
                        <div class="card-body">
                            <div class="form-group">
                                <label for="tanya">Question</label>
                                <input type="text" class="form-control @error('tanya') is-invalid @enderror" 
                                       id="tanya" name="tanya" value="{{ old('tanya', $faq->tanya) }}"
                                       placeholder="Enter the question" required>
                                @error('tanya')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="jawab">Answer</label>
                                <textarea class="form-control @error('jawab') is-invalid @enderror" 
                                          id="jawab" name="jawab" rows="6"
                                          placeholder="Enter the answer" required>{{ old('jawab', $faq->jawab) }}</textarea>
                                @error('jawab')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        </div>
                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary" id="submitBtn">
                                <span class="btn-text">
                                    <i class="fas fa-save"></i> Update FAQ
                                </span>
                            </button>
                            <a href="{{ route('admin.faq.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

@section('scripts')
<script src="{{ asset('js/admin-loading.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    const questionInput = document.getElementById('tanya');
    const answerTextarea = document.getElementById('jawab');
    
    // Handle form submission with custom messages
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Simple validation
        let isValid = true;
        const requiredFields = form.querySelectorAll('[required]');
        
        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                field.classList.add('is-invalid');
                isValid = false;
            } else {
                field.classList.remove('is-invalid');
                field.classList.add('is-valid');
            }
        });
        
        if (isValid) {
            // Show loading with pulse animation
            adminFormLoader.showLoading('Updating FAQ data...', 'pulse');
            adminFormLoader.startProgress();
            
            // Disable form elements
            const submitBtn = form.querySelector('button[type="submit"]');
            submitBtn.disabled = true;
            submitBtn.classList.add('btn-loading');
            
            // Submit form immediately
            form.submit();
        }
    });
    
    // Character count for question
    const questionCharCountDiv = document.createElement('div');
    questionCharCountDiv.className = 'text-muted mt-1';
    questionCharCountDiv.style.fontSize = '0.875em';
    questionInput.parentNode.appendChild(questionCharCountDiv);
    
    function updateQuestionCharCount() {
        const length = questionInput.value.length;
        const maxLength = 200;
        questionCharCountDiv.textContent = `${length} characters`;
        
        if (length > maxLength) {
            questionCharCountDiv.className = 'text-warning mt-1';
            questionCharCountDiv.textContent = `${length} characters (recommended: ${maxLength} max)`;
        } else {
            questionCharCountDiv.className = 'text-muted mt-1';
        }
    }
    
    // Character count for answer
    const answerCharCountDiv = document.createElement('div');
    answerCharCountDiv.className = 'text-muted mt-1';
    answerCharCountDiv.style.fontSize = '0.875em';
    answerTextarea.parentNode.appendChild(answerCharCountDiv);
    
    function updateAnswerCharCount() {
        const length = answerTextarea.value.length;
        const maxLength = 1000;
        answerCharCountDiv.textContent = `${length} characters`;
        
        if (length > maxLength) {
            answerCharCountDiv.className = 'text-warning mt-1';
            answerCharCountDiv.textContent = `${length} characters (recommended: ${maxLength} max)`;
        } else {
            answerCharCountDiv.className = 'text-muted mt-1';
        }
    }
    
    questionInput.addEventListener('input', updateQuestionCharCount);
    answerTextarea.addEventListener('input', updateAnswerCharCount);
    updateQuestionCharCount();
    updateAnswerCharCount();
    
    // Auto-resize textarea
    function autoResize(textarea) {
        textarea.style.height = 'auto';
        textarea.style.height = textarea.scrollHeight + 'px';
    }
    
    answerTextarea.addEventListener('input', function() {
        autoResize(this);
    });
    
    // Initial resize
    autoResize(answerTextarea);
});
</script>
@endsection

@endsection
