<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduQuiz - Master Your Subjects</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
            --light: #f8f9fa;
            --dark: #212529;
            --success: #4bb543;
            --warning: #ffcc00;
            --danger: #dc3545;
            --shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }

        body {
            background-color: #f5f7ff;
            color: var(--dark);
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Header Styles */
        header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 1rem 0;
            box-shadow: var(--shadow);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.8rem;
            font-weight: 700;
        }

        .logo i {
            color: var(--accent);
        }

        .nav-links {
            display: flex;
            gap: 25px;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: var(--transition);
        }

        .nav-links a:hover {
            color: var(--accent);
        }

        .auth-buttons {
            display: flex;
            gap: 15px;
        }

        .btn {
            padding: 8px 20px;
            border-radius: 30px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            border: none;
        }

        .btn-outline {
            background: transparent;
            border: 2px solid white;
            color: white;
        }

        .btn-outline:hover {
            background: white;
            color: var(--primary);
        }

        .btn-primary {
            background: var(--accent);
            color: white;
        }

        .btn-primary:hover {
            background: #3ab0d5;
            transform: translateY(-2px);
        }

        /* Hamburger Menu Styles */
        .hamburger {
            display: none;
            flex-direction: column;
            justify-content: space-between;
            width: 30px;
            height: 21px;
            background: transparent;
            border: none;
            cursor: pointer;
            padding: 0;
        }

        .hamburger span {
            display: block;
            height: 3px;
            width: 100%;
            background-color: white;
            border-radius: 3px;
            transition: var(--transition);
        }

        /* Sidebar Styles */
        .sidebar {
            position: fixed;
            top: 0;
            right: -300px;
            width: 300px;
            height: 100vh;
            background: white;
            box-shadow: -5px 0 15px rgba(0, 0, 0, 0.1);
            transition: var(--transition);
            z-index: 1000;
            padding: 2rem;
            overflow-y: auto;
        }

        .sidebar.active {
            right: 0;
        }

        .sidebar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #eee;
        }

        .sidebar-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--secondary);
        }

        .sidebar-close {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: var(--dark);
        }

        .sidebar-nav {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .sidebar-nav a {
            color: var(--dark);
            text-decoration: none;
            font-weight: 500;
            padding: 0.8rem 1rem;
            border-radius: 8px;
            transition: var(--transition);
        }

        .sidebar-nav a:hover {
            background: rgba(67, 97, 238, 0.1);
            color: var(--primary);
        }

        .sidebar-auth {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid #eee;
        }

        .sidebar-auth .btn {
            width: 100%;
            text-align: center;
        }

        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            opacity: 0;
            visibility: hidden;
            transition: var(--transition);
            z-index: 999;
        }

        .overlay.active {
            opacity: 1;
            visibility: visible;
        }

        /* Hero Section */
        .hero {
            padding: 4rem 0;
            text-align: center;
            background: linear-gradient(rgba(67, 97, 238, 0.05), rgba(67, 97, 238, 0.05)), url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 100 100"><rect width="100" height="100" fill="%234361ee" opacity="0.05"/><path d="M0 0L100 100M100 0L0 100" stroke="%234361ee" stroke-width="0.5" opacity="0.1"/></svg>');
        }

        .hero h1 {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: var(--secondary);
        }

        .hero p {
            font-size: 1.2rem;
            max-width: 700px;
            margin: 0 auto 2rem;
            color: #555;
        }

        /* Main Content */
        .main-content {
            padding: 2rem 0 4rem;
            flex: 1;
        }

        .section-title {
            text-align: center;
            margin-bottom: 2rem;
            color: var(--secondary);
            position: relative;
        }

        .section-title:after {
            content: '';
            display: block;
            width: 80px;
            height: 4px;
            background: var(--accent);
            margin: 10px auto;
            border-radius: 2px;
        }

        /* Card Grid */
        .card-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
            margin-bottom: 3rem;
        }

        .card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: var(--transition);
            cursor: pointer;
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 12px 20px rgba(0, 0, 0, 0.15);
        }

        .card-header {
            padding: 20px;
            background: var(--primary);
            color: white;
            text-align: center;
        }

        .card-body {
            padding: 20px;
            text-align: center;
        }

        .card-icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
            color: var(--primary);
        }

        .card-title {
            font-size: 1.4rem;
            margin-bottom: 10px;
            color: var(--secondary);
        }

        .card-text {
            color: #666;
            margin-bottom: 15px;
        }

        /* Subject and Chapter Lists */
        .subject-list, .chapter-list {
            display: none;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
            margin-bottom: 3rem;
        }

        /* Back Button */
        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--primary);
            background: none;
            border: none;
            font-size: 1rem;
            cursor: pointer;
            margin-bottom: 20px;
            transition: var(--transition);
            width: auto;
            padding: 8px 16px;
            border-radius: 6px;
            border: 1px solid var(--primary);
        }

        .back-btn:hover {
            color: var(--secondary);
            background: rgba(67, 97, 238, 0.1);
        }

        /* Container for back button and title */
        .subject-selection-header,
        .chapter-selection-header {
            grid-column: 1 / -1;
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-bottom: 10px;
        }

        /* Ensure proper spacing */
        #subject-selection .card-grid,
        #chapter-selection .card-grid {
            grid-column: 1 / -1;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        /* MCQ Section Styles */
        .mcq-container {
            display: none;
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: var(--shadow);
            margin: 20px auto;
        }

        .mcq-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
            flex-wrap: wrap;
            gap: 15px;
        }

        .timer-section {
            display: flex;
            align-items: center;
            gap: 10px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 10px 20px;
            border-radius: 25px;
            font-weight: 600;
            box-shadow: var(--shadow);
        }

        .timer-section.warning {
            background: linear-gradient(135deg, var(--warning), #ff9500);
        }

        .timer-section.danger {
            background: linear-gradient(135deg, var(--danger), #c82333);
            animation: pulse 1s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        .timer-icon {
            font-size: 1.2rem;
        }

        .time-left {
            font-size: 1.1rem;
            font-family: 'Courier New', monospace;
        }

        .mcq-info {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .mcq-chapter {
            font-size: 1.4rem;
            color: var(--secondary);
            font-weight: 600;
        }

        .mcq-stats {
            color: #666;
            font-size: 0.9rem;
        }

        /* Questions Grid */
        .questions-grid {
            display: grid;
            gap: 25px;
            margin-bottom: 30px;
        }

        .question-card {
            background: var(--light);
            border-radius: 10px;
            padding: 25px;
            border-left: 4px solid var(--primary);
            box-shadow: var(--shadow);
            transition: var(--transition);
        }

        .question-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
        }

        .question-header {
            display: flex;
            justify-content: between;
            align-items: flex-start;
            margin-bottom: 20px;
            gap: 15px;
        }

        .question-number {
            background: var(--primary);
            color: white;
            width: 35px;
            height: 35px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            flex-shrink: 0;
        }

        .question-text {
            font-size: 1.1rem;
            line-height: 1.5;
            color: var(--dark);
            flex-grow: 1;
        }

        .options-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 12px;
        }

        .option {
            display: flex;
            align-items: center;
            padding: 15px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            cursor: pointer;
            transition: var(--transition);
            background: white;
        }

        .option:hover {
            border-color: var(--primary);
            background: rgba(67, 97, 238, 0.05);
        }

        .option.selected {
            border-color: var(--primary);
            background: rgba(67, 97, 238, 0.1);
        }

        .option input {
            margin-right: 15px;
            transform: scale(1.2);
        }

        .option label {
            cursor: pointer;
            font-size: 1rem;
            flex-grow: 1;
        }

        /* Submit Section */
        .submit-section {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }

        .submit-btn {
            background: linear-gradient(135deg, var(--success), #3a9c35);
            color: white;
            border: none;
            padding: 15px 40px;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 30px;
            cursor: pointer;
            transition: var(--transition);
            box-shadow: var(--shadow);
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(58, 156, 53, 0.3);
        }

        .questions-count {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 15px;
            flex-wrap: wrap;
        }

        .count-item {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 0.9rem;
            color: #666;
        }

        .count-badge {
            width: 20px;
            height: 20px;
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .answered { background: var(--success); color: white; }
        .unanswered { background: #6c757d; color: white; }

        /* Footer */
        footer {
            background: var(--dark);
            color: white;
            padding: 3rem 0 2rem;
            margin-top: auto;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-bottom: 2rem;
        }

        .footer-column h3 {
            margin-bottom: 20px;
            color: var(--accent);
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 10px;
        }

        .footer-links a {
            color: #ddd;
            text-decoration: none;
            transition: var(--transition);
        }

        .footer-links a:hover {
            color: var(--accent);
            padding-left: 5px;
        }

        .social-icons {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .social-icons a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            color: white;
            transition: var(--transition);
        }

        .social-icons a:hover {
            background: var(--accent);
            transform: translateY(-3px);
        }

        .copyright {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: #aaa;
            font-size: 0.9rem;
        }

        /* NEW STYLES FOR RESULTS AND EXPLANATIONS */
        .result-container {
            display: none;
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: var(--shadow);
            margin: 20px auto;
        }

        .result-header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #eee;
        }

        .score-display {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--secondary);
            margin: 15px 0;
        }

        .score-percentage {
            font-size: 1.2rem;
            color: #666;
            margin-bottom: 20px;
        }

        .score-breakdown {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .score-item {
            text-align: center;
            padding: 15px;
            border-radius: 10px;
            min-width: 120px;
            box-shadow: var(--shadow);
        }

        .score-correct {
            background: rgba(75, 181, 67, 0.1);
            border: 1px solid var(--success);
        }

        .score-incorrect {
            background: rgba(220, 53, 69, 0.1);
            border: 1px solid var(--danger);
        }

        .score-unanswered {
            background: rgba(108, 117, 125, 0.1);
            border: 1px solid #6c757d;
        }

        .score-value {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .score-label {
            font-size: 0.9rem;
            color: #666;
        }

        .result-actions {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 30px;
            flex-wrap: wrap;
        }

        .result-btn {
            padding: 12px 25px;
            border-radius: 30px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            border: none;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-review {
            background: var(--primary);
            color: white;
        }

        .btn-review:hover {
            background: #3a56d4;
        }

        .btn-print {
            background: var(--accent);
            color: white;
        }

        .btn-print:hover {
            background: #3ab0d5;
        }

        .btn-retry {
            background: var(--success);
            color: white;
        }

        .btn-retry:hover {
            background: #3a9c35;
        }

        .btn-home {
            background: var(--secondary);
            color: white;
        }

        .btn-home:hover {
            background: #2d0a7a;
        }

        /* Question Review Styles */
        .review-container {
            display: none;
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: var(--shadow);
            margin: 20px auto;
        }

        .review-header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #eee;
        }

        .review-actions {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 30px;
            flex-wrap: wrap;
        }

        /* Enhanced Question Card for Results */
        .question-card.correct {
            border-left-color: var(--success);
            background: rgba(75, 181, 67, 0.05);
        }

        .question-card.incorrect {
            border-left-color: var(--danger);
            background: rgba(220, 53, 69, 0.05);
        }

        .question-card.unanswered {
            border-left-color: #6c757d;
            background: rgba(108, 117, 125, 0.05);
        }

        .option.correct-answer {
            border-color: var(--success);
            background: rgba(75, 181, 67, 0.1);
        }

        .option.user-correct {
            border-color: var(--success);
            background: rgba(75, 181, 67, 0.2);
        }

        .option.user-incorrect {
            border-color: var(--danger);
            background: rgba(220, 53, 69, 0.2);
        }

        .explanation {
            margin-top: 15px;
            padding: 15px;
            background: rgba(67, 97, 238, 0.05);
            border-radius: 8px;
            border-left: 3px solid var(--primary);
        }

        .explanation-title {
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--secondary);
        }

        .result-indicator {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            margin-left: 10px;
        }

        .correct-indicator {
            background: rgba(75, 181, 67, 0.2);
            color: var(--success);
        }

        .incorrect-indicator {
            background: rgba(220, 53, 69, 0.2);
            color: var(--danger);
        }

        .unanswered-indicator {
            background: rgba(108, 117, 125, 0.2);
            color: #6c757d;
        }

        /* Print Styles */
        @media print {
            header, footer, .back-btn, .submit-section, .result-actions, .review-actions {
                display: none !important;
            }
            
            .mcq-container, .result-container, .review-container {
                box-shadow: none;
                padding: 0;
                margin: 0;
            }
            
            body {
                background: white;
                color: black;
            }
        }

        /* Responsive Design */
        @media (max-width: 1024px) {
            .card-grid, .subject-list, .chapter-list {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .hamburger {
                display: flex;
            }

            .nav-links, .auth-buttons {
                display: none;
            }

            .navbar {
                flex-direction: row;
                justify-content: space-between;
            }

            .logo {
                font-size: 1.5rem;
            }

            .hero h1 {
                font-size: 2.2rem;
            }

            .card-grid {
                grid-template-columns: 1fr;
            }

            .subject-list, 
            .chapter-list {
                grid-template-columns: 1fr;
            }

            #subject-selection .card-grid,
            #chapter-selection .card-grid {
                grid-template-columns: 1fr;
            }

            .mcq-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .timer-section {
                align-self: stretch;
                justify-content: center;
            }

            .options-grid {
                grid-template-columns: 1fr;
            }

            .question-header {
                flex-direction: column;
            }

            .question-number {
                align-self: flex-start;
            }

            .score-breakdown {
                flex-direction: column;
                align-items: center;
            }

            .result-actions, .review-actions {
                flex-direction: column;
                align-items: center;
            }

            .result-btn {
                width: 100%;
                max-width: 250px;
                justify-content: center;
            }
        }

        @media (max-width: 480px) {
            .sidebar {
                width: 280px;
            }

            .mcq-container, .result-container, .review-container {
                padding: 20px;
            }

            .question-card {
                padding: 20px;
            }

            .timer-section {
                padding: 8px 15px;
                font-size: 0.9rem;
            }

            .score-display {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Header and other HTML structure remains the same -->
    <!-- ... (copy all the HTML from your original file) ... -->


       <!-- Header -->
    <header>
        <div class="container">
            <nav class="navbar">
                <div class="logo">
                    <i class="fas fa-graduation-cap"></i>
                    <span>EduQuiz</span>
                </div>
                
                <!-- Desktop Navigation -->
                <div class="nav-links">
                    <a href="#">Home</a>
                    <a href="#">About</a>
                    <a href="#">Features</a>
                    <a href="#">Contact</a>
                </div>
                
                <!-- Desktop Auth Buttons -->
                <div class="auth-buttons">
                    <button class="btn btn-outline">Login</button>
                    <button class="btn btn-primary">Sign Up</button>
                </div>
                
                <!-- Mobile Hamburger Menu -->
                <button class="hamburger" id="hamburger">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <h1>Master Your Subjects with Interactive MCQs</h1>
            <p>Practice with thousands of multiple-choice questions tailored for classes 6 to 10. Improve your knowledge and ace your exams!</p>
            <button class="btn btn-primary" style="padding: 12px 30px; font-size: 1.1rem;">
                Get Started <i class="fas fa-arrow-right"></i>
            </button>
        </div>
    </section>

    <!-- Main Content -->
    <section class="main-content">
        <div class="container">
            <!-- Class Selection -->
            <div id="class-selection">
                <h2 class="section-title">Select Your Class</h2>
                <div class="card-grid">
                    <div class="card" onclick="showSubjects('Class 6')">
                        <div class="card-header">
                            <h3>Class 6</h3>
                        </div>
                        <div class="card-body">
                            <i class="fas fa-book card-icon"></i>
                            <h4 class="card-title">Beginner Level</h4>
                            <p class="card-text">Build strong foundation with basic concepts</p>
                        </div>
                    </div>
                    <div class="card" onclick="showSubjects('Class 7')">
                        <div class="card-header">
                            <h3>Class 7</h3>
                        </div>
                        <div class="card-body">
                            <i class="fas fa-book-open card-icon"></i>
                            <h4 class="card-title">Intermediate Level</h4>
                            <p class="card-text">Expand your knowledge with advanced topics</p>
                        </div>
                    </div>
                    <div class="card" onclick="showSubjects('Class 8')">
                        <div class="card-header">
                            <h3>Class 8</h3>
                        </div>
                        <div class="card-body">
                            <i class="fas fa-atom card-icon"></i>
                            <h4 class="card-title">Advanced Level</h4>
                            <p class="card-text">Prepare for higher classes with complex concepts</p>
                        </div>
                    </div>
                    <div class="card" onclick="showSubjects('Class 9')">
                        <div class="card-header">
                            <h3>Class 9</h3>
                        </div>
                        <div class="card-body">
                            <i class="fas fa-flask card-icon"></i>
                            <h4 class="card-title">Foundation Level</h4>
                            <p class="card-text">Build strong base for board examinations</p>
                        </div>
                    </div>
                    <div class="card" onclick="showSubjects('Class 10')">
                        <div class="card-header">
                            <h3>Class 10</h3>
                        </div>
                        <div class="card-body">
                            <i class="fas fa-chart-line card-icon"></i>
                            <h4 class="card-title">Board Level</h4>
                            <p class="card-text">Excel in your board exams with focused practice</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Subject Selection -->
            <div id="subject-selection" class="subject-list">
                <div class="subject-selection-header">
                    <button class="back-btn" onclick="showClasses()">
                        <i class="fas fa-arrow-left"></i> Back to Classes
                    </button>
                    <h2 class="section-title">Select Subject for <span id="selected-class">Class 6</span></h2>
                </div>
                <div class="card-grid">
                    <!-- Subjects will be dynamically loaded here -->
                </div>
            </div>

            <!-- Chapter Selection -->
            <div id="chapter-selection" class="chapter-list">
                <div class="chapter-selection-header">
                    <button class="back-btn" onclick="showSubjects()">
                        <i class="fas fa-arrow-left"></i> Back to Subjects
                    </button>
                    <h2 class="section-title">Select Chapter for <span id="selected-subject">Mathematics</span></h2>
                </div>
                <div class="card-grid">
                    <!-- Chapters will be dynamically loaded here -->
                </div>
            </div>

            <!-- MCQ Interface -->
            <div id="mcq-interface" class="mcq-container">
                <button class="back-btn" onclick="showChapters()">
                    <i class="fas fa-arrow-left"></i> Back to Chapters
                </button>
                <div class="mcq-header">
                    <div class="mcq-info">
                        <div class="mcq-chapter" id="mcq-chapter">Chapter: Real Numbers</div>
                        <div class="mcq-stats" id="mcq-stats">Mathematics • Class 10 • 10 Questions</div>
                    </div>
                    <div class="timer-section" id="timer">
                        <i class="fas fa-clock timer-icon"></i>
                        <span class="time-left" id="time-left">10:00</span>
                    </div>
                </div>

                <div class="questions-grid" id="questions-container">
                    <!-- Questions will be dynamically loaded here -->
                </div>

                <div class="submit-section">
                    <button class="submit-btn" onclick="submitTest()">
                        <i class="fas fa-paper-plane"></i> Submit Test
                    </button>
                    <div class="questions-count">
                        <div class="count-item">
                            <span class="count-badge answered" id="answered-count">0</span>
                            <span>Answered</span>
                        </div>
                        <div class="count-item">
                            <span class="count-badge unanswered" id="unanswered-count">10</span>
                            <span>Unanswered</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Results Container -->
            <div id="result-container" class="result-container">
                <div class="result-header">
                    <h2>Test Results</h2>
                    <div class="score-display" id="score-display">0/10</div>
                    <div class="score-percentage" id="score-percentage">0%</div>
                </div>
                
                <div class="score-breakdown">
                    <div class="score-item score-correct">
                        <div class="score-value" id="correct-count">0</div>
                        <div class="score-label">Correct</div>
                    </div>
                    <div class="score-item score-incorrect">
                        <div class="score-value" id="incorrect-count">0</div>
                        <div class="score-label">Incorrect</div>
                    </div>
                    <div class="score-item score-unanswered">
                        <div class="score-value" id="unanswered-result-count">0</div>
                        <div class="score-label">Unanswered</div>
                    </div>
                </div>
                
                <div class="result-actions">
                    <button class="result-btn btn-review" onclick="showReview()">
                        <i class="fas fa-list"></i> Review Answers
                    </button>
                    <button class="result-btn btn-print" onclick="printResults()">
                        <i class="fas fa-print"></i> Print Results
                    </button>
                    <button class="result-btn btn-retry" onclick="retryTest()">
                        <i class="fas fa-redo"></i> Retry Test
                    </button>
                    <button class="result-btn btn-home" onclick="showClasses()">
                        <i class="fas fa-home"></i> Back to Home
                    </button>
                </div>
            </div>

            <!-- Review Container -->
            <div id="review-container" class="review-container">
                <div class="review-header">
                    <h2>Question Review</h2>
                    <p>Review your answers and learn from explanations</p>
                </div>
                
                <div class="questions-grid" id="review-questions-container">
                    <!-- Questions with answers and explanations will be loaded here -->
                </div>
                
                <div class="review-actions">
                    <button class="result-btn btn-print" onclick="printReview()">
                        <i class="fas fa-print"></i> Print Review
                    </button>
                    <button class="result-btn btn-home" onclick="showClasses()">
                        <i class="fas fa-home"></i> Back to Home
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h3>EduQuiz</h3>
                    <p>Master your subjects with our comprehensive MCQ platform designed for students of classes 6 to 10.</p>
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="footer-column">
                    <h3>Quick Links</h3>
                    <ul class="footer-links">
                        <li><a href="#">Home</a></li>
                        <li><a href="#">About Us</a></li>
                        <li><a href="#">Features</a></li>
                        <li><a href="#">Pricing</a></li>
                        <li><a href="#">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Classes</h3>
                    <ul class="footer-links">
                        <li><a href="#">Class 6</a></li>
                        <li><a href="#">Class 7</a></li>
                        <li><a href="#">Class 8</a></li>
                        <li><a href="#">Class 9</a></li>
                        <li><a href="#">Class 10</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Contact Us</h3>
                    <ul class="footer-links">
                        <li><i class="fas fa-map-marker-alt"></i> 123 Education Street, City</li>
                        <li><i class="fas fa-phone"></i> +1 234 567 8900</li>
                        <li><i class="fas fa-envelope"></i> info@eduguiz.com</li>
                    </ul>
                </div>
            </div>
            <div class="copyright">
                &copy; 2023 EduQuiz. All rights reserved.
            </div>
        </div>
    </footer>

    <!-- Sidebar for Mobile -->
    <div class="overlay" id="overlay"></div>
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo">
                <i class="fas fa-graduation-cap"></i>
                <span>EduQuiz</span>
            </div>
            <button class="sidebar-close" id="sidebar-close">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <nav class="sidebar-nav">
            <a href="#">Home</a>
            <a href="#">About</a>
            <a href="#">Features</a>
            <a href="#">Contact</a>
        </nav>
        <div class="sidebar-auth">
            <button class="btn btn-outline" style="color: var(--primary); border-color: var(--primary);">Login</button>
            <button class="btn btn-primary">Sign Up</button>
        </div>
    </div>



    <script>
    // Updated JavaScript to use database API

    // Navigation state
    let currentClass = "";
    let currentSubject = "";
    let currentChapter = "";
    let userAnswers = [];
    let timeLeft = 600;
    let timerInterval;
    let currentQuestions = [];

    // Show class selection (initial view)
    function showClasses() {
        document.getElementById('class-selection').style.display = 'block';
        document.getElementById('subject-selection').style.display = 'none';
        document.getElementById('chapter-selection').style.display = 'none';
        document.getElementById('mcq-interface').style.display = 'none';
        document.getElementById('result-container').style.display = 'none';
        document.getElementById('review-container').style.display = 'none';
        
        // Load classes from database
        loadClasses();
    }

    // Load classes from API
    function loadClasses() {
        fetch('api.php?action=get_classes')
            .then(response => response.json())
            .then(classes => {
                const classGrid = document.querySelector('#class-selection .card-grid');
                classGrid.innerHTML = '';
                
                classes.forEach(cls => {
                    const card = document.createElement('div');
                    card.className = 'card';
                    card.onclick = () => showSubjects(cls.id, cls.class_name);
                    card.innerHTML = `
                        <div class="card-header">
                            <h3>${cls.class_name}</h3>
                        </div>
                        <div class="card-body">
                            <i class="fas fa-book card-icon"></i>
                            <h4 class="card-title">${cls.class_name}</h4>
                            <p class="card-text">${cls.description}</p>
                        </div>
                    `;
                    classGrid.appendChild(card);
                });
            })
            .catch(error => {
                console.error('Error loading classes:', error);
                alert('Error loading classes. Please try again.');
            });
    }

    // Show subjects for selected class
    function showSubjects(classId, className) {
        currentClass = { id: classId, name: className };
        document.getElementById('selected-class').textContent = className;
        
        fetch(`api.php?action=get_subjects&class_id=${classId}`)
            .then(response => response.json())
            .then(subjects => {
                const subjectGrid = document.querySelector('#subject-selection .card-grid');
                subjectGrid.innerHTML = '';
                
                subjects.forEach(subject => {
                    const card = document.createElement('div');
                    card.className = 'card';
                    card.onclick = () => showChaptersForSubject(subject.id, subject.subject_name);
                    card.innerHTML = `
                        <div class="card-header" style="background: ${subject.color || '#4361ee'}">
                            <h3>${subject.subject_name}</h3>
                        </div>
                        <div class="card-body">
                            <i class="${subject.icon || 'fas fa-book'} card-icon" style="color: ${subject.color || '#4361ee'}"></i>
                            <h4 class="card-title">${subject.subject_name}</h4>
                            <p class="card-text">Explore ${subject.subject_name} chapters and practice MCQs</p>
                        </div>
                    `;
                    subjectGrid.appendChild(card);
                });
                
                document.getElementById('class-selection').style.display = 'none';
                document.getElementById('subject-selection').style.display = 'grid';
                document.getElementById('chapter-selection').style.display = 'none';
                document.getElementById('mcq-interface').style.display = 'none';
                document.getElementById('result-container').style.display = 'none';
                document.getElementById('review-container').style.display = 'none';
            })
            .catch(error => {
                console.error('Error loading subjects:', error);
                alert('Error loading subjects. Please try again.');
            });
    }

    // Show chapters for selected subject
    function showChaptersForSubject(subjectId, subjectName) {
        currentSubject = { id: subjectId, name: subjectName };
        document.getElementById('selected-subject').textContent = subjectName;
        
        fetch(`api.php?action=get_chapters&subject_id=${subjectId}`)
            .then(response => response.json())
            .then(chapters => {
                const chapterGrid = document.querySelector('#chapter-selection .card-grid');
                chapterGrid.innerHTML = '';
                
                chapters.forEach(chapter => {
                    const card = document.createElement('div');
                    card.className = 'card';
                    card.onclick = () => showMCQs(chapter.id, chapter.chapter_name);
                    card.innerHTML = `
                        <div class="card-header">
                            <h3>${chapter.chapter_name}</h3>
                        </div>
                        <div class="card-body">
                            <i class="fas fa-list-ol card-icon"></i>
                            <h4 class="card-title">${chapter.chapter_name}</h4>
                            <p class="card-text">Practice MCQs for ${chapter.chapter_name}</p>
                        </div>
                    `;
                    chapterGrid.appendChild(card);
                });
                
                document.getElementById('class-selection').style.display = 'none';
                document.getElementById('subject-selection').style.display = 'none';
                document.getElementById('chapter-selection').style.display = 'grid';
                document.getElementById('mcq-interface').style.display = 'none';
                document.getElementById('result-container').style.display = 'none';
                document.getElementById('review-container').style.display = 'none';
            })
            .catch(error => {
                console.error('Error loading chapters:', error);
                alert('Error loading chapters. Please try again.');
            });
    }

    // Show MCQs for selected chapter
    function showMCQs(chapterId, chapterName) {
        currentChapter = { id: chapterId, name: chapterName };
        document.getElementById('mcq-chapter').textContent = `Chapter: ${chapterName}`;
        
        fetch(`api.php?action=get_questions&chapter_id=${chapterId}`)
            .then(response => response.json())
            .then(questions => {
                if (questions.length === 0) {
                    alert('No questions available for this chapter yet.');
                    return;
                }
                
                currentQuestions = questions;
                document.getElementById('mcq-stats').textContent = `${currentSubject.name} • ${currentClass.name} • ${questions.length} Questions`;
                
                document.getElementById('class-selection').style.display = 'none';
                document.getElementById('subject-selection').style.display = 'none';
                document.getElementById('chapter-selection').style.display = 'none';
                document.getElementById('mcq-interface').style.display = 'block';
                document.getElementById('result-container').style.display = 'none';
                document.getElementById('review-container').style.display = 'none';
                
                initializeTest();
            })
            .catch(error => {
                console.error('Error loading questions:', error);
                alert('Error loading questions. Please try again.');
            });
    }

    // Initialize the MCQ test
    function initializeTest() {
        userAnswers = new Array(currentQuestions.length).fill(null);
        timeLeft = 600;
        renderQuestions();
        startTimer();
        updateAnswerCount();
    }

    // Render all questions
    function renderQuestions() {
        const container = document.getElementById('questions-container');
        container.innerHTML = '';

        currentQuestions.forEach((question, index) => {
            const questionCard = document.createElement('div');
            questionCard.className = 'question-card';
            questionCard.innerHTML = `
                <div class="question-header">
                    <div class="question-number">${index + 1}</div>
                    <div class="question-text">${question.question_text}</div>
                </div>
                <div class="options-grid">
                    <div class="option ${userAnswers[index] === 0 ? 'selected' : ''}" onclick="selectAnswer(${index}, 0)">
                        <input type="radio" name="question${index}" id="q${index}opt0" ${userAnswers[index] === 0 ? 'checked' : ''}>
                        <label for="q${index}opt0">${question.option1}</label>
                    </div>
                    <div class="option ${userAnswers[index] === 1 ? 'selected' : ''}" onclick="selectAnswer(${index}, 1)">
                        <input type="radio" name="question${index}" id="q${index}opt1" ${userAnswers[index] === 1 ? 'checked' : ''}>
                        <label for="q${index}opt1">${question.option2}</label>
                    </div>
                    <div class="option ${userAnswers[index] === 2 ? 'selected' : ''}" onclick="selectAnswer(${index}, 2)">
                        <input type="radio" name="question${index}" id="q${index}opt2" ${userAnswers[index] === 2 ? 'checked' : ''}>
                        <label for="q${index}opt2">${question.option3}</label>
                    </div>
                    <div class="option ${userAnswers[index] === 3 ? 'selected' : ''}" onclick="selectAnswer(${index}, 3)">
                        <input type="radio" name="question${index}" id="q${index}opt3" ${userAnswers[index] === 3 ? 'checked' : ''}>
                        <label for="q${index}opt3">${question.option4}</label>
                    </div>
                </div>
            `;
            container.appendChild(questionCard);
        });
    }

    // Select answer
    function selectAnswer(questionIndex, optionIndex) {
        userAnswers[questionIndex] = optionIndex;
        renderQuestions();
        updateAnswerCount();
    }

    // Update answer count
    function updateAnswerCount() {
        const answered = userAnswers.filter(answer => answer !== null).length;
        const unanswered = currentQuestions.length - answered;
        
        document.getElementById('answered-count').textContent = answered;
        document.getElementById('unanswered-count').textContent = unanswered;
    }

    // Timer functions
    function startTimer() {
        updateTimerDisplay();
        timerInterval = setInterval(() => {
            timeLeft--;
            updateTimerDisplay();
            
            if (timeLeft <= 0) {
                clearInterval(timerInterval);
                autoSubmit();
            }
        }, 1000);
    }

    function updateTimerDisplay() {
        const minutes = Math.floor(timeLeft / 60);
        const seconds = timeLeft % 60;
        const timeString = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
        
        document.getElementById('time-left').textContent = timeString;
        
        // Update timer color based on remaining time
        const timerElement = document.getElementById('timer');
        timerElement.classList.remove('warning', 'danger');
        
        if (timeLeft <= 120) { // 2 minutes left
            timerElement.classList.add('danger');
        } else if (timeLeft <= 300) { // 5 minutes left
            timerElement.classList.add('warning');
        }
    }

    // Auto submit when time is up
    function autoSubmit() {
        alert('Time is up! Your test is being submitted automatically.');
        calculateScore();
    }

    // Manual submit
    function submitTest() {
        const unanswered = userAnswers.filter(answer => answer === null).length;
        
        if (unanswered > 0) {
            const confirmSubmit = confirm(`You have ${unanswered} unanswered questions. Are you sure you want to submit?`);
            if (!confirmSubmit) return;
        }
        
        clearInterval(timerInterval);
        calculateScore();
    }

    // Calculate and display score
    function calculateScore() {
        let correct = 0;
        let incorrect = 0;
        let unanswered = 0;
        
        currentQuestions.forEach((question, index) => {
            if (userAnswers[index] === null) {
                unanswered++;
            } else if (userAnswers[index] === (question.correct_answer - 1)) { // Database uses 1-4, we use 0-3
                correct++;
            } else {
                incorrect++;
            }
        });
        
        const percentage = (correct / currentQuestions.length) * 100;
        
        // Update result display
        document.getElementById('score-display').textContent = `${correct}/${currentQuestions.length}`;
        document.getElementById('score-percentage').textContent = `${percentage.toFixed(1)}%`;
        document.getElementById('correct-count').textContent = correct;
        document.getElementById('incorrect-count').textContent = incorrect;
        document.getElementById('unanswered-result-count').textContent = unanswered;
        
        // Show results container
        document.getElementById('mcq-interface').style.display = 'none';
        document.getElementById('result-container').style.display = 'block';
    }

    // Show review of all questions with answers and explanations
    function showReview() {
        const container = document.getElementById('review-questions-container');
        container.innerHTML = '';

        currentQuestions.forEach((question, index) => {
            const userAnswer = userAnswers[index];
            const correctAnswerIndex = question.correct_answer - 1; // Convert 1-4 to 0-3
            const isCorrect = userAnswer === correctAnswerIndex;
            const isUnanswered = userAnswer === null;
            
            let resultClass = '';
            let resultIndicator = '';
            
            if (isUnanswered) {
                resultClass = 'unanswered';
                resultIndicator = '<span class="result-indicator unanswered-indicator">Unanswered</span>';
            } else if (isCorrect) {
                resultClass = 'correct';
                resultIndicator = '<span class="result-indicator correct-indicator">Correct</span>';
            } else {
                resultClass = 'incorrect';
                resultIndicator = '<span class="result-indicator incorrect-indicator">Incorrect</span>';
            }
            
            const options = [
                question.option1,
                question.option2,
                question.option3,
                question.option4
            ];
            
            const questionCard = document.createElement('div');
            questionCard.className = `question-card ${resultClass}`;
            questionCard.innerHTML = `
                <div class="question-header">
                    <div class="question-number">${index + 1}</div>
                    <div class="question-text">${question.question_text} ${resultIndicator}</div>
                </div>
                <div class="options-grid">
                    ${options.map((option, optIndex) => {
                        let optionClass = '';
                        if (optIndex === correctAnswerIndex) {
                            optionClass = 'correct-answer';
                        } else if (userAnswer === optIndex && userAnswer !== correctAnswerIndex) {
                            optionClass = 'user-incorrect';
                        } else if (userAnswer === optIndex && userAnswer === correctAnswerIndex) {
                            optionClass = 'user-correct';
                        }
                        
                        return `
                            <div class="option ${optionClass}">
                                <input type="radio" name="review-question${index}" id="review-q${index}opt${optIndex}" 
                                       ${userAnswer === optIndex ? 'checked' : ''} disabled>
                                <label for="review-q${index}opt${optIndex}">${option}</label>
                            </div>
                        `;
                    }).join('')}
                </div>
                <div class="explanation">
                    <div class="explanation-title">Explanation:</div>
                    <div>${question.explanation || 'No explanation available.'}</div>
                </div>
            `;
            container.appendChild(questionCard);
        });
        
        document.getElementById('result-container').style.display = 'none';
        document.getElementById('review-container').style.display = 'block';
    }

    // Print results
    function printResults() {
        window.print();
    }

    // Print review
    function printReview() {
        window.print();
    }

    // Retry the same test
    function retryTest() {
        if (confirm('Are you sure you want to retry this test? Your previous answers will be lost.')) {
            showMCQs(currentChapter.id, currentChapter.name);
        }
    }

    // Go back to chapters
    function showChapters() {
        if (confirm('Are you sure you want to leave? Your progress will be lost.')) {
            clearInterval(timerInterval);
            showChaptersForSubject(currentSubject.id, currentSubject.name);
        }
    }

    // Sidebar functionality
    document.addEventListener('DOMContentLoaded', function() {
        const hamburger = document.getElementById('hamburger');
        const sidebar = document.getElementById('sidebar');
        const sidebarClose = document.getElementById('sidebar-close');
        const overlay = document.getElementById('overlay');
        
        function openSidebar() {
            sidebar.classList.add('active');
            overlay.classList.add('active');
            document.body.style.overflow = 'hidden';
        }
        
        function closeSidebar() {
            sidebar.classList.remove('active');
            overlay.classList.remove('active');
            document.body.style.overflow = 'auto';
        }
        
        hamburger.addEventListener('click', openSidebar);
        sidebarClose.addEventListener('click', closeSidebar);
        overlay.addEventListener('click', closeSidebar);
        
        // Close sidebar when clicking on links
        const sidebarLinks = document.querySelectorAll('.sidebar-nav a');
        sidebarLinks.forEach(link => {
            link.addEventListener('click', closeSidebar);
        });

        // Initialize the page
        showClasses();
    });
</script>
</body>
</html>