<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduQuiz - Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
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
            max-width: 1000px;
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

        @media (max-width: 768px) {
            .options-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1><i class="fas fa-plus-circle"></i> Add New MCQ Question</h1>
        
        <div id="message" class="message"></div>
        
        <form id="questionForm">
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

            <div class="form-group">
                <label for="question_text">Question:</label>
                <textarea id="question_text" name="question_text" placeholder="Enter your question here..." required></textarea>
            </div>

            <div class="options-grid">
                <div class="form-group">
                    <label for="option1">Option 1:</label>
                    <div class="option-item">
                        <input type="radio" name="correct_answer" value="1" required>
                        <input type="text" id="option1" name="option1" placeholder="Option 1" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="option2">Option 2:</label>
                    <div class="option-item">
                        <input type="radio" name="correct_answer" value="2" required>
                        <input type="text" id="option2" name="option2" placeholder="Option 2" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="option3">Option 3:</label>
                    <div class="option-item">
                        <input type="radio" name="correct_answer" value="3" required>
                        <input type="text" id="option3" name="option3" placeholder="Option 3" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="option4">Option 4:</label>
                    <div class="option-item">
                        <input type="radio" name="correct_answer" value="4" required>
                        <input type="text" id="option4" name="option4" placeholder="Option 4" required>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label for="explanation">Explanation:</label>
                <textarea id="explanation" name="explanation" placeholder="Provide explanation for the correct answer..."></textarea>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Add Question
            </button>
        </form>
    </div>

    <script>
        // Load classes on page load
        document.addEventListener('DOMContentLoaded', function() {
            loadClasses();
        });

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
                    });
            } else {
                chapterSelect.disabled = true;
                chapterSelect.innerHTML = '<option value="">Select Chapter</option>';
            }
        });

        // Handle form submission
        document.getElementById('questionForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const questionData = {
                question_text: formData.get('question_text'),
                option1: formData.get('option1'),
                option2: formData.get('option2'),
                option3: formData.get('option3'),
                option4: formData.get('option4'),
                correct_answer: parseInt(formData.get('correct_answer')),
                explanation: formData.get('explanation'),
                chapter_id: parseInt(formData.get('chapter'))
            };

            fetch('api.php?action=add_question', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(questionData)
            })
            .then(response => response.json())
            .then(result => {
                const messageDiv = document.getElementById('message');
                if (result.success) {
                    messageDiv.className = 'message success';
                    messageDiv.textContent = result.message;
                    messageDiv.style.display = 'block';
                    document.getElementById('questionForm').reset();
                } else {
                    messageDiv.className = 'message error';
                    messageDiv.textContent = result.message;
                    messageDiv.style.display = 'block';
                }
                
                // Hide message after 5 seconds
                setTimeout(() => {
                    messageDiv.style.display = 'none';
                }, 5000);
            });
        });
    </script>
</body>
</html>