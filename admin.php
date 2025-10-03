<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduQuiz - Admin Panel</title>
    
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- CKEditor 4 Full All CDN -->
    <script src="https://cdn.ckeditor.com/4.22.1/full-all/ckeditor.js"></script>
    
    <!-- MathJax CDN -->
    <script src="https://polyfill.io/v3/polyfill.min.js?features=es6"></script>
    <script id="MathJax-script" async src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js"></script>
    
    <style>
        /* Previous CSS styles remain the same */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        :root {
            --primary: #4361ee;
            --secondary: #3a0ca3;
            --accent: #4cc9f0;
            --success: #4bb543;
            --danger: #dc3545;
        }

        body {
            background-color: #f5f7ff;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        h1 {
            color: var(--secondary);
            margin-bottom: 30px;
            text-align: center;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--secondary);
        }

        select, input, textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        select:focus, input:focus, textarea:focus {
            border-color: var(--primary);
            outline: none;
        }

        textarea {
            height: 100px;
            resize: vertical;
        }

        .options-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 20px;
        }

        .option-item {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .option-item input[type="radio"] {
            width: auto;
        }

        .option-item label {
            margin-bottom: 0;
            color: #666;
        }

        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 30px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background: #3a56d4;
            transform: translateY(-2px);
        }

        .message {
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
            display: none;
        }

        .success {
            background: rgba(75, 181, 67, 0.2);
            color: var(--success);
            border: 1px solid var(--success);
        }

        .error {
            background: rgba(220, 53, 69, 0.2);
            color: var(--danger);
            border: 1px solid var(--danger);
        }

        /* CKEditor Custom Styles */
        .cke_chrome {
            border-radius: 8px !important;
            border: 2px solid #e9ecef !important;
            overflow: hidden;
        }

        .cke_top {
            background: #f8f9fa !important;
            border-bottom: 1px solid #e9ecef !important;
        }

        .cke_bottom {
            background: #f8f9fa !important;
            border-top: 1px solid #e9ecef !important;
        }

        .cke_button {
            border-radius: 4px !important;
        }

        .cke_button_on {
            background: var(--primary) !important;
        }

        /* MathJax Preview */
        .math-preview {
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 15px;
            margin-top: 10px;
            min-height: 50px;
        }

        .preview-title {
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--secondary);
        }

        /* Editor Instructions */
        .editor-instructions {
            background: #e7f3ff;
            border: 1px solid #b3d9ff;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
        }

        .instructions-title {
            font-weight: 600;
            margin-bottom: 10px;
            color: var(--primary);
        }

        .instructions-list {
            list-style-type: none;
            padding-left: 0;
        }

        .instructions-list li {
            margin-bottom: 8px;
            padding-left: 20px;
            position: relative;
        }

        .instructions-list li:before {
            content: "•";
            color: var(--primary);
            font-weight: bold;
            position: absolute;
            left: 0;
        }

        /* Tab Navigation */
        .tab-navigation {
            display: flex;
            margin-bottom: 20px;
            border-bottom: 2px solid #e9ecef;
        }

        .tab-button {
            padding: 12px 24px;
            background: none;
            border: none;
            font-weight: 600;
            color: #666;
            cursor: pointer;
            transition: all 0.3s ease;
            border-bottom: 3px solid transparent;
        }

        .tab-button.active {
            color: var(--primary);
            border-bottom-color: var(--primary);
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        /* Upload Progress */
        .upload-progress {
            display: none;
            background: #e7f3ff;
            border: 1px solid #b3d9ff;
            border-radius: 8px;
            padding: 10px;
            margin-top: 10px;
            text-align: center;
        }

        .progress-bar {
            width: 100%;
            height: 20px;
            background: #f0f0f0;
            border-radius: 10px;
            overflow: hidden;
            margin: 10px 0;
        }

        .progress-fill {
            height: 100%;
            background: var(--primary);
            width: 0%;
            transition: width 0.3s ease;
        }

        @media (max-width: 768px) {
            .options-grid {
                grid-template-columns: 1fr;
            }
            
            .tab-navigation {
                flex-direction: column;
            }
            
            .tab-button {
                text-align: left;
                border-bottom: 1px solid #e9ecef;
                border-left: 3px solid transparent;
            }
            
            .tab-button.active {
                border-left-color: var(--primary);
                border-bottom-color: #e9ecef;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1><i class="fas fa-plus-circle"></i> Add New MCQ Question</h1>
        
        <div id="message" class="message"></div>
        
        <!-- Editor Instructions -->
        <div class="editor-instructions">
            <div class="instructions-title"><i class="fas fa-info-circle"></i> Editor Instructions</div>
            <ul class="instructions-list">
                <li>Use the toolbar for formatting text (bold, italic, lists, etc.)</li>
                <li>For mathematical equations, use the MathType button or type LaTeX between $$ symbols</li>
                <li>Example: $$\frac{a}{b}$$ or $$x = \frac{-b \pm \sqrt{b^2-4ac}}{2a}$$</li>
                <li>You can insert tables, images, and other media using the toolbar</li>
                <li>Click the image button to upload images directly from your computer</li>
                <li>Supported image formats: JPG, JPEG, PNG, GIF, WebP (Max 5MB)</li>
                <li>Equations will be rendered automatically in the preview</li>
            </ul>
        </div>

        <!-- Upload Progress -->
        <div id="upload-progress" class="upload-progress">
            <div id="progress-text">Uploading image...</div>
            <div class="progress-bar">
                <div class="progress-fill" id="progress-fill"></div>
            </div>
        </div>

        <!-- Tab Navigation -->
        <div class="tab-navigation">
            <button class="tab-button active" onclick="switchTab('basic')">Basic Information</button>
            <button class="tab-button" onclick="switchTab('question')">Question & Options</button>
            <button class="tab-button" onclick="switchTab('explanation')">Explanation</button>
        </div>

        <form id="questionForm" enctype="multipart/form-data">
            <!-- Basic Information Tab -->
            <div id="basic-tab" class="tab-content active">
                <div class="form-group">
                    <label for="class">Class:</label>
                    <select id="class" name="class" required>
                        <option value="">Select Class</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="subject">Subject:</label>
                    <select id="subject" name="subject" required disabled>
                        <option value="">Select Subject</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="chapter">Chapter:</label>
                    <select id="chapter" name="chapter" required disabled>
                        <option value="">Select Chapter</option>
                    </select>
                </div>
            </div>

            <!-- Question & Options Tab -->
            <div id="question-tab" class="tab-content">
                <div class="form-group">
                    <label for="question_text">Question:</label>
                    <textarea id="question_text" name="question_text" placeholder="Enter your question here..."></textarea>
                    <div class="math-preview">
                        <div class="preview-title">Preview:</div>
                        <div id="question-preview"></div>
                    </div>
                </div>

                <div class="options-grid">
                    <div class="form-group">
                        <label for="option1">Option 1:</label>
                        <div class="option-item">
                            <input type="radio" name="correct_answer" value="1" required>
                            <textarea id="option1" name="option1" placeholder="Option 1" class="option-textarea"></textarea>
                        </div>
                        <div class="math-preview">
                            <div class="preview-title">Preview:</div>
                            <div id="option1-preview"></div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="option2">Option 2:</label>
                        <div class="option-item">
                            <input type="radio" name="correct_answer" value="2" required>
                            <textarea id="option2" name="option2" placeholder="Option 2" class="option-textarea"></textarea>
                        </div>
                        <div class="math-preview">
                            <div class="preview-title">Preview:</div>
                            <div id="option2-preview"></div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="option3">Option 3:</label>
                        <div class="option-item">
                            <input type="radio" name="correct_answer" value="3" required>
                            <textarea id="option3" name="option3" placeholder="Option 3" class="option-textarea"></textarea>
                        </div>
                        <div class="math-preview">
                            <div class="preview-title">Preview:</div>
                            <div id="option3-preview"></div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="option4">Option 4:</label>
                        <div class="option-item">
                            <input type="radio" name="correct_answer" value="4" required>
                            <textarea id="option4" name="option4" placeholder="Option 4" class="option-textarea"></textarea>
                        </div>
                        <div class="math-preview">
                            <div class="preview-title">Preview:</div>
                            <div id="option4-preview"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Explanation Tab -->
            <div id="explanation-tab" class="tab-content">
                <div class="form-group">
                    <label for="explanation">Explanation:</label>
                    <textarea id="explanation" name="explanation" placeholder="Provide detailed explanation for the correct answer..."></textarea>
                    <div class="math-preview">
                        <div class="preview-title">Preview:</div>
                        <div id="explanation-preview"></div>
                    </div>
                </div>
            </div>

            <div style="text-align: center; margin-top: 30px;">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Add Question
                </button>
            </div>
        </form>
    </div>

    <script>
        // CKEditor Configuration with Image Upload
        const editorConfig = {
            extraPlugins: 'mathjax,uploadimage',
            mathJaxLib: 'https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js',
            filebrowserUploadUrl: 'upload.php',
            filebrowserUploadMethod: 'form',
            height: 200,
            toolbar: [
                { name: 'document', items: ['Source', '-', 'Save', 'NewPage', 'Preview', 'Print', '-', 'Templates'] },
                { name: 'clipboard', items: ['Cut', 'Copy', 'Paste', 'PasteText', 'PasteFromWord', '-', 'Undo', 'Redo'] },
                { name: 'editing', items: ['Find', 'Replace', '-', 'SelectAll', '-', 'Scayt'] },
                { name: 'forms', items: ['Form', 'Checkbox', 'Radio', 'TextField', 'Textarea', 'Select', 'Button', 'ImageButton', 'HiddenField'] },
                '/',
                { name: 'basicstyles', items: ['Bold', 'Italic', 'Underline', 'Strike', 'Subscript', 'Superscript', '-', 'CopyFormatting', 'RemoveFormat'] },
                { name: 'paragraph', items: ['NumberedList', 'BulletedList', '-', 'Outdent', 'Indent', '-', 'Blockquote', 'CreateDiv', '-', 'JustifyLeft', 'JustifyCenter', 'JustifyRight', 'JustifyBlock', '-', 'BidiLtr', 'BidiRtl'] },
                { name: 'links', items: ['Link', 'Unlink', 'Anchor'] },
                { name: 'insert', items: ['Image', 'Flash', 'Table', 'HorizontalRule', 'Smiley', 'SpecialChar', 'PageBreak', 'Iframe'] },
                '/',
                { name: 'styles', items: ['Styles', 'Format', 'Font', 'FontSize'] },
                { name: 'colors', items: ['TextColor', 'BGColor'] },
                { name: 'tools', items: ['Maximize', 'ShowBlocks'] },
                { name: 'math', items: ['MathType', 'ChemType'] }
            ],
            removeButtons: '',
            format_tags: 'p;h1;h2;h3;pre',
            removeDialogTabs: 'image:advanced;link:advanced',
            mathJaxClass: 'math-tex'
        };

        // Initialize CKEditor instances
        let questionEditor, option1Editor, option2Editor, option3Editor, option4Editor, explanationEditor;

        // Load classes on page load
        document.addEventListener('DOMContentLoaded', function() {
            loadClasses();
            // Initialize editors after a short delay to ensure CKEDITOR is loaded
            setTimeout(initializeEditors, 100);
        });

        // Initialize CKEditor instances
        function initializeEditors() {
            try {
                // Check if CKEDITOR is available
                if (typeof CKEDITOR === 'undefined') {
                    console.error('CKEDITOR is not loaded');
                    showMessage('Rich text editor failed to load. Please check your internet connection.', 'error');
                    return;
                }

                // Configure file upload request
                CKEDITOR.on('instanceReady', function(ev) {
                    ev.editor.on('fileUploadRequest', function(evt) {
                        showUploadProgress();
                    });
                    
                    ev.editor.on('fileUploadResponse', function(evt) {
                        hideUploadProgress();
                    });
                });

                // Question Editor
                questionEditor = CKEDITOR.replace('question_text', editorConfig);
                questionEditor.on('change', function() {
                    updatePreview('question-preview', questionEditor.getData());
                });

                // Option Editors
                option1Editor = CKEDITOR.replace('option1', editorConfig);
                option1Editor.on('change', function() {
                    updatePreview('option1-preview', option1Editor.getData());
                });

                option2Editor = CKEDITOR.replace('option2', editorConfig);
                option2Editor.on('change', function() {
                    updatePreview('option2-preview', option2Editor.getData());
                });

                option3Editor = CKEDITOR.replace('option3', editorConfig);
                option3Editor.on('change', function() {
                    updatePreview('option3-preview', option3Editor.getData());
                });

                option4Editor = CKEDITOR.replace('option4', editorConfig);
                option4Editor.on('change', function() {
                    updatePreview('option4-preview', option4Editor.getData());
                });

                // Explanation Editor
                explanationEditor = CKEDITOR.replace('explanation', editorConfig);
                explanationEditor.on('change', function() {
                    updatePreview('explanation-preview', explanationEditor.getData());
                });

                console.log('All CKEditor instances initialized successfully');

            } catch (error) {
                console.error('Error initializing CKEditor:', error);
                showMessage('Error initializing text editors. Please refresh the page.', 'error');
            }
        }

        // Show upload progress
        function showUploadProgress() {
            const progressElement = document.getElementById('upload-progress');
            const progressFill = document.getElementById('progress-fill');
            progressElement.style.display = 'block';
            
            // Simulate progress animation
            let progress = 0;
            const interval = setInterval(() => {
                progress += 5;
                progressFill.style.width = progress + '%';
                if (progress >= 90) {
                    clearInterval(interval);
                }
            }, 100);
        }

        // Hide upload progress
        function hideUploadProgress() {
            const progressElement = document.getElementById('upload-progress');
            const progressFill = document.getElementById('progress-fill');
            progressFill.style.width = '100%';
            
            setTimeout(() => {
                progressElement.style.display = 'none';
                progressFill.style.width = '0%';
            }, 1000);
        }

        // Update MathJax preview
        function updatePreview(previewId, content) {
            const previewElement = document.getElementById(previewId);
            if (previewElement) {
                previewElement.innerHTML = content;
                
                // Re-render MathJax
                if (window.MathJax) {
                    MathJax.typesetPromise([previewElement]).catch(function(err) {
                        console.log('MathJax error:', err);
                    });
                }
            }
        }

        // Tab switching function
        function switchTab(tabName) {
            // Hide all tabs
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Remove active class from all buttons
            document.querySelectorAll('.tab-button').forEach(button => {
                button.classList.remove('active');
            });
            
            // Show selected tab
            document.getElementById(tabName + '-tab').classList.add('active');
            
            // Add active class to clicked button
            event.target.classList.add('active');
        }

        // Load classes from API
        function loadClasses() {
            fetch('api.php?action=get_classes')
                .then(response => response.json())
                .then(classes => {
                    const classSelect = document.getElementById('class');
                    classes.forEach(cls => {
                        const option = document.createElement('option');
                        option.value = cls.id;
                        option.textContent = cls.class_name;
                        classSelect.appendChild(option);
                    });
                })
                .catch(error => {
                    console.error('Error loading classes:', error);
                    showMessage('Error loading classes. Please try again.', 'error');
                });
        }

        // Load subjects when class is selected
        document.getElementById('class').addEventListener('change', function() {
            const classId = this.value;
            const subjectSelect = document.getElementById('subject');
            const chapterSelect = document.getElementById('chapter');
            
            if (classId) {
                subjectSelect.disabled = false;
                fetch(`api.php?action=get_subjects&class_id=${classId}`)
                    .then(response => response.json())
                    .then(subjects => {
                        subjectSelect.innerHTML = '<option value="">Select Subject</option>';
                        subjects.forEach(subject => {
                            const option = document.createElement('option');
                            option.value = subject.id;
                            option.textContent = subject.subject_name;
                            subjectSelect.appendChild(option);
                        });
                    })
                    .catch(error => {
                        console.error('Error loading subjects:', error);
                        showMessage('Error loading subjects. Please try again.', 'error');
                    });
            } else {
                subjectSelect.disabled = true;
                subjectSelect.innerHTML = '<option value="">Select Subject</option>';
                chapterSelect.disabled = true;
                chapterSelect.innerHTML = '<option value="">Select Chapter</option>';
            }
        });

        // Load chapters when subject is selected
        document.getElementById('subject').addEventListener('change', function() {
            const subjectId = this.value;
            const chapterSelect = document.getElementById('chapter');
            
            if (subjectId) {
                chapterSelect.disabled = false;
                fetch(`api.php?action=get_chapters&subject_id=${subjectId}`)
                    .then(response => response.json())
                    .then(chapters => {
                        chapterSelect.innerHTML = '<option value="">Select Chapter</option>';
                        chapters.forEach(chapter => {
                            const option = document.createElement('option');
                            option.value = chapter.id;
                            option.textContent = chapter.chapter_name;
                            chapterSelect.appendChild(option);
                        });
                    })
                    .catch(error => {
                        console.error('Error loading chapters:', error);
                        showMessage('Error loading chapters. Please try again.', 'error');
                    });
            } else {
                chapterSelect.disabled = true;
                chapterSelect.innerHTML = '<option value="">Select Chapter</option>';
            }
        });

        // Show message function
        function showMessage(message, type) {
            const messageDiv = document.getElementById('message');
            messageDiv.textContent = message;
            messageDiv.className = `message ${type}`;
            messageDiv.style.display = 'block';
            
            setTimeout(() => {
                messageDiv.style.display = 'none';
            }, 5000);
        }

        // Handle form submission
        document.getElementById('questionForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Get data from CKEditor instances
            const questionData = {
                question_text: questionEditor ? questionEditor.getData() : document.getElementById('question_text').value,
                option1: option1Editor ? option1Editor.getData() : document.getElementById('option1').value,
                option2: option2Editor ? option2Editor.getData() : document.getElementById('option2').value,
                option3: option3Editor ? option3Editor.getData() : document.getElementById('option3').value,
                option4: option4Editor ? option4Editor.getData() : document.getElementById('option4').value,
                correct_answer: parseInt(document.querySelector('input[name="correct_answer"]:checked').value),
                explanation: explanationEditor ? explanationEditor.getData() : document.getElementById('explanation').value,
                chapter_id: parseInt(document.getElementById('chapter').value)
            };

            // Validate form
            if (!questionData.chapter_id) {
                showMessage('Please select a chapter.', 'error');
                return;
            }

            if (!questionData.question_text.trim()) {
                showMessage('Please enter a question.', 'error');
                return;
            }

            if (!questionData.option1.trim() || !questionData.option2.trim() || 
                !questionData.option3.trim() || !questionData.option4.trim()) {
                showMessage('Please fill in all options.', 'error');
                return;
            }

            fetch('api.php?action=add_question', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(questionData)
            })
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    showMessage(result.message, 'success');
                    resetForm();
                } else {
                    showMessage(result.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error adding question:', error);
                showMessage('Error adding question. Please try again.', 'error');
            });
        });

        // Reset form after successful submission
        function resetForm() {
            document.getElementById('questionForm').reset();
            
            // Clear CKEditor instances
            if (questionEditor) questionEditor.setData('');
            if (option1Editor) option1Editor.setData('');
            if (option2Editor) option2Editor.setData('');
            if (option3Editor) option3Editor.setData('');
            if (option4Editor) option4Editor.setData('');
            if (explanationEditor) explanationEditor.setData('');
            
            // Clear previews
            document.querySelectorAll('.math-preview > div:last-child').forEach(preview => {
                preview.innerHTML = '';
            });
            
            // Reset to first tab
            switchTab('basic');
        }
    </script>
</body>
</html>