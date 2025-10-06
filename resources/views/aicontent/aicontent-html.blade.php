<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TheyCal - AI Content Platform</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <meta name="description" content="Generate SEO-optimized content with AI technology using TheyCal">

    <style>
        section {
            background-color: #0F172A !important;
            color: #FFFFFF;
            line-height: 1.6;
        }

        #changePasswordModal {
            display: none;
        }

        #changeLanguageModal {
            display: none;
        }

        .d-flex.flex-wrap.flex-column-fluid {
            display: flex;
            flex-wrap: wrap;
            flex-direction: column;
            flex: 1 1 auto;
            overflow: hidden;
        }

        /* Base Styles */
        :root {
            --primary-color: #0F172A;
            --gradient-start: #2A5CAA;
            --gradient-end: #3D8DF5;
            --text-light: #FFFFFF;
            --text-muted: #94A3B8;
            --accent-color: #38BDF8;
            --error-color: #EF4444;
            --success-color: #10B981;
            --transition-speed: 0.3s;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: #0F172A;
            color: #FFFFFF;
            line-height: 1.6;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            font-weight: 700;
            margin-bottom: 1rem;
            color: #FFFFFF
        }

        a {
            text-decoration: none;
            color: #FFFFFF;
            transition: all var(--transition-speed) ease;
        }

        .hidden {
            display: none !important;
        }

        /* Header */
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem 5%;
            background-color: rgba(15, 23, 42, 0.9);
            position: sticky;
            top: 0;
            z-index: 1000;
            backdrop-filter: blur(10px);
        }

        .logo-container {
            display: flex;
            align-items: center;
        }

        .logo {
            font-size: 2rem;
            font-weight: 800;
            position: relative;
            animation: bounce 1s ease-in-out infinite alternate;
        }

        .logo-dot {
            color: #38BDF8;
        }

        nav ul {
            display: flex;
            list-style: none;
        }

        nav ul li {
            margin-left: 2rem;
        }

        nav ul li a {
            font-weight: 500;
            padding: 0.5rem 0;
            position: relative;
        }

        nav ul li a::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #2A5CAA, #3D8DF5);
            transition: width var(--transition-speed) ease;
        }

        nav ul li a:hover::after {
            width: 100%;
        }

        /* Hero Section */
        .hero {
            min-height: 80vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(145deg, rgba(15, 23, 42, 0.95), rgba(15, 23, 42, 0.8)),
                url('https://images.unsplash.com/photo-1451187580459-43490279c0fa?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
            text-align: center;
            padding: 2rem 5%;
        }

        .hero-content {
            max-width: 800px;
        }

        .hero h1 {
            font-size: 3.5rem;
            margin-bottom: 1.5rem;
            line-height: 1.2;
            background: linear-gradient(90deg, #2A5CAA, #3D8DF5);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .hero p {
            font-size: 1.25rem;
            color: #94A3B8;
            margin-bottom: 2rem;
        }

        .cta-button {
            display: inline-block;
            background: linear-gradient(90deg, #2A5CAA, #3D8DF5);
            padding: 1rem 2rem;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all var(--transition-speed) ease;
            box-shadow: 0 4px 15px rgba(42, 92, 170, 0.3);
        }

        .cta-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(42, 92, 170, 0.5);
        }

        /* Section Styling */
        section {
            padding: 5rem 5%;
        }

        section h2 {
            font-size: 2.5rem;
            margin-bottom: 3rem;
            text-align: center;
            position: relative;
            display: inline-block;
            left: 50%;
            transform: translateX(-50%);
        }

        section h2::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(90deg, #2A5CAA, #3D8DF5);
        }

        /* Content Generator Section */
        .content-generator {
            background-color: rgba(15, 23, 42, 0.5);
        }

        .generator-container {
            display: flex;
            flex-direction: column;
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .input-container {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        textarea#user-query {
            width: 100%;
            padding: 1.5rem;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            background-color: rgba(255, 255, 255, 0.05);
            color: #FFFFFF;
            font-size: 1rem;
            min-height: 150px;
            resize: vertical;
            transition: all var(--transition-speed) ease;
        }

        textarea#user-query:focus {
            outline: none;
            border-color: #38BDF8;
            box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.3);
        }

        .generate-button {
            align-self: flex-end;
            background: linear-gradient(90deg, #2A5CAA, #3D8DF5);
            color: #FFFFFF;
            border: none;
            padding: 1rem 2rem;
            border-radius: 50px;
            font-weight: 600;
            cursor: pointer;
            transition: all var(--transition-speed) ease;
            box-shadow: 0 4px 15px rgba(42, 92, 170, 0.3);
        }

        .generate-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(42, 92, 170, 0.5);
        }

        .output-container {
            background-color: rgba(255, 255, 255, 0.03);
            border-radius: 10px;
            padding: 2rem;
            min-height: 300px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            position: relative;
        }

        .loading-indicator {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background-color: rgba(15, 23, 42, 0.8);
            border-radius: 10px;
            z-index: 5;
        }

        .spinner {
            width: 50px;
            height: 50px;
            border: 5px solid rgba(255, 255, 255, 0.1);
            border-top-color: #38BDF8;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin-bottom: 1rem;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        .result-container {
            height: 100%;
        }

        #generated-title {
            margin-bottom: 1.5rem;
            color: #38BDF8;
        }

        #generated-content {
            color: #94A3B8;
            line-height: 1.8;
        }

        /* Roadmap Visualizer */
        .roadmap-visualizer {
            background-color: rgba(15, 23, 42, 0.8);
        }

        .timeline-container {
            max-width: 900px;
            margin: 0 auto;
            position: relative;
        }

        .timeline-container::before {
            content: '';
            position: absolute;
            left: 50%;
            top: 0;
            transform: translateX(-50%);
            width: 4px;
            height: 100%;
            background: linear-gradient(to bottom, #2A5CAA, #3D8DF5);
        }

        .timeline-item {
            margin-bottom: 3rem;
            position: relative;
            display: flex;
            align-items: center;
        }

        .timeline-item:nth-child(odd) {
            flex-direction: row-reverse;
        }

        .timeline-icon {
            background: linear-gradient(135deg, #2A5CAA, #3D8DF5);
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            z-index: 2;
            box-shadow: 0 4px 15px rgba(42, 92, 170, 0.3);
            transition: all var(--transition-speed) ease;
        }

        .timeline-item.active .timeline-icon {
            transform: scale(1.15);
            box-shadow: 0 8px 25px rgba(42, 92, 170, 0.5);
        }

        .timeline-content {
            width: calc(50% - 50px);
            padding: 1.5rem;
            background-color: rgba(255, 255, 255, 0.03);
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all var(--transition-speed) ease;
        }

        .timeline-item.active .timeline-content {
            background-color: rgba(255, 255, 255, 0.05);
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(15, 23, 42, 0.3);
            border-color: rgba(56, 189, 248, 0.3);
        }

        .timeline-item h3 {
            margin-bottom: 0.5rem;
            color: var (--accent-color);
        }

        .timeline-item p {
            color: #94A3B8;
        }

        /* Daily Blog */
        .daily-blog {
            background-color: rgba(15, 23, 42, 0.5);
        }

        .category-filter {
            display: flex;
            justify-content: center;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .category-btn {
            background-color: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #94A3B8;
            padding: 0.75rem 1.5rem;
            border-radius: 50px;
            cursor: pointer;
            transition: all var(--transition-speed) ease;
        }

        .category-btn:hover,
        .category-btn.active {
            background-color: rgba(56, 189, 248, 0.1);
            color: #38BDF8;
            border-color: rgba(56, 189, 248, 0.3);
        }

        .blog-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .blog-post {
            background-color: rgba(255, 255, 255, 0.03);
            border-radius: 10px;
            overflow: hidden;
            transition: all var(--transition-speed) ease;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .blog-post:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(15, 23, 42, 0.3);
        }

        .blog-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .blog-content {
            padding: 1.5rem;
        }

        .blog-category {
            display: inline-block;
            background-color: rgba(56, 189, 248, 0.1);
            color: #38BDF8;
            padding: 0.25rem 0.75rem;
            border-radius: 50px;
            font-size: 0.75rem;
            margin-bottom: 1rem;
        }

        .blog-post h3 {
            margin-bottom: 0.5rem;
        }

        .blog-post p {
            color: #94A3B8;
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }

        .blog-date {
            color: #94A3B8;
            font-size: 0.8rem;
            display: flex;
            align-items: center;
        }

        .blog-date i {
            margin-right: 0.5rem;
        }

        /* Contact Form */
        .contact-form {
            background-color: rgba(15, 23, 42, 0.8);
        }

        .form-container {
            max-width: 800px;
            margin: 0 auto;
            background-color: rgba(255, 255, 255, 0.03);
            border-radius: 10px;
            padding: 2rem;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #94A3B8;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 1rem;
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            background-color: rgba(255, 255, 255, 0.05);
            color: #FFFFFF;
            font-size: 1rem;
            transition: all var(--transition-speed) ease;
        }

        .form-group textarea {
            min-height: 150px;
            resize: vertical;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: #38BDF8;
            box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.3);
        }

        .submit-button {
            background: linear-gradient(90deg, #2A5CAA, #3D8DF5);
            color: #FFFFFF;
            border: none;
            padding: 1rem 2rem;
            border-radius: 50px;
            font-weight: 600;
            cursor: pointer;
            transition: all var(--transition-speed) ease;
            box-shadow: 0 4px 15px rgba(42, 92, 170, 0.3);
            display: block;
            width: 100%;
        }

        .submit-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(42, 92, 170, 0.5);
        }

        /* Footer */
        footer {
            background-color: rgba(15, 23, 42, 0.9);
            padding: 4rem 5% 2rem;
        }

        .footer-content {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .footer-logo {
            flex: 0 0 300px;
        }

        .footer-logo h2 {
            font-size: 2rem;
            margin-bottom: 1rem;
        }

        .footer-logo p {
            color: #94A3B8;
        }

        .footer-links h3,
        .footer-social h3 {
            margin-bottom: 1.5rem;
            color: #38BDF8;
        }

        .footer-links ul {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 0.75rem;
        }

        .footer-links a {
            color: #94A3B8;
            transition: all var(--transition-speed) ease;
        }

        .footer-links a:hover {
            color: #FFFFFF;
        }

        .social-icons {
            display: flex;
            gap: 1rem;
        }

        .social-icons a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background-color: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
            transition: all var(--transition-speed) ease;
        }

        .social-icons a:hover {
            background-color: rgba(56, 189, 248, 0.2);
            transform: translateY(-3px);
        }

        .footer-bottom {
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .footer-bottom p {
            color: #94A3B8;
            font-size: 0.9rem;
        }

        /* Animations */
        @keyframes bounce {
            from {
                transform: translateY(0);
            }

            to {
                transform: translateY(-10px);
            }
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .hero h1 {
                font-size: 2.75rem;
            }

            section h2 {
                font-size: 2rem;
            }

            .timeline-container::before {
                left: 30px;
            }

            .timeline-item {
                flex-direction: row !important;
            }

            .timeline-content {
                width: calc(100% - 80px);
                margin-left: 20px;
            }
        }

        @media (max-width: 768px) {
            header {
                flex-direction: column;
                gap: 1rem;
            }

            nav ul {
                margin-top: 1rem;
            }

            nav ul li {
                margin-left: 1rem;
                margin-right: 1rem;
            }

            .hero h1 {
                font-size: 2.25rem;
            }

            section {
                padding: 3rem 5%;
            }

            .footer-content {
                flex-direction: column;
                gap: 3rem;
            }
        }

        @media (max-width: 576px) {
            .hero h1 {
                font-size: 1.75rem;
            }

            .hero p {
                font-size: 1rem;
            }

            nav ul {
                flex-wrap: wrap;
                justify-content: center;
            }

            section h2 {
                font-size: 1.75rem;
            }
        }

        /* Content Planner Section */
        .content-planner {
            background-color: rgba(15, 23, 42, 0.5);
            padding-bottom: 6rem;
        }

        .planner-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 2rem;
        }

        .planner-controls {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .date-navigation {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .date-navigation h3 {
            margin-bottom: 0;
            min-width: 150px;
            text-align: center;
        }

        .nav-button {
            background-color: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #FFFFFF;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all var(--transition-speed) ease;
        }

        .nav-button:hover {
            background-color: rgba(56, 189, 248, 0.1);
            transform: translateY(-2px);
        }

        .view-options {
            display: flex;
            gap: 0.5rem;
        }

        .view-btn {
            background-color: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #94A3B8;
            padding: 0.5rem 1rem;
            border-radius: 50px;
            cursor: pointer;
            transition: all var(--transition-speed) ease;
        }

        .view-btn:hover,
        .view-btn.active {
            background-color: rgba(56, 189, 248, 0.1);
            color: #38BDF8;
            border-color: rgba(56, 189, 248, 0.3);
        }

        .calendar-container {
            background-color: rgba(255, 255, 255, 0.03);
            border-radius: 10px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .weekdays-header {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            background-color: rgba(15, 23, 42, 0.7);
            padding: 1rem 0;
            text-align: center;
            font-weight: 600;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            grid-auto-rows: minmax(120px, auto);
        }

        .calendar-day {
            padding: 0.5rem;
            border-right: 1px solid rgba(255, 255, 255, 0.05);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            min-height: 120px;
            transition: all var(--transition-speed) ease;
            position: relative;
        }

        .calendar-day:hover {
            background-color: rgba(255, 255, 255, 0.02);
        }

        .day-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.5rem;
        }

        .day-number {
            font-weight: 600;
        }

        .add-content {
            opacity: 0;
            background-color: rgba(56, 189, 248, 0.2);
            color: #38BDF8;
            width: 22px;
            height: 22px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.9rem;
            cursor: pointer;
            border: none;
            transition: all var(--transition-speed) ease;
        }

        .calendar-day:hover .add-content {
            opacity: 1;
        }

        .day-content {
            font-size: 0.8rem;
            overflow: hidden;
        }

        .content-item {
            padding: 0.3rem 0.5rem;
            border-radius: 4px;
            margin-bottom: 0.3rem;
            font-size: 0.75rem;
            cursor: pointer;
            transition: all var(--transition-speed) ease;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .content-item:hover {
            transform: translateY(-1px);
        }

        .content-type-blog {
            background-color: rgba(99, 102, 241, 0.15);
            border-left: 3px solid rgba(99, 102, 241, 0.8);
        }

        .content-type-social {
            background-color: rgba(239, 68, 68, 0.15);
            border-left: 3px solid rgba(239, 68, 68, 0.8);
        }

        .content-type-email {
            background-color: rgba(16, 185, 129, 0.15);
            border-left: 3px solid rgba(16, 185, 129, 0.8);
        }

        .content-type-video {
            background-color: rgba(245, 158, 11, 0.15);
            border-left: 3px solid rgba(245, 158, 11, 0.8);
        }

        .other-month {
            color: #94A3B8;
            background-color: rgba(15, 23, 42, 0.3);
        }

        .today {
            background-color: rgba(56, 189, 248, 0.05);
        }

        .content-schedule {
            background-color: rgba(255, 255, 255, 0.03);
            border-radius: 10px;
            padding: 1.5rem;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .content-schedule h3 {
            margin-bottom: 1.5rem;
            color: #38BDF8;
        }

        .scheduled-items {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .scheduled-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem;
            background-color: rgba(255, 255, 255, 0.02);
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.05);
            transition: all var(--transition-speed) ease;
        }

        .scheduled-item:hover {
            transform: translateY(-2px);
            border-color: rgba(56, 189, 248, 0.2);
        }

        .scheduled-info {
            flex: 1;
        }

        .scheduled-title {
            font-weight: 600;
            margin-bottom: 0.3rem;
        }

        .scheduled-meta {
            display: flex;
            align-items: center;
            gap: 1rem;
            color: #94A3B8;
            font-size: 0.8rem;
        }

        .scheduled-actions {
            display: flex;
            gap: 0.5rem;
        }

        .action-button {
            background: none;
            border: none;
            color: #94A3B8;
            cursor: pointer;
            transition: all var(--transition-speed) ease;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 4px;
        }

        .action-button:hover {
            background-color: rgba(255, 255, 255, 0.05);
            color: #FFFFFF;
        }

        .edit-button:hover {
            color: #38BDF8;
        }

        .delete-button:hover {
            color: #EF4444;
        }

        /* Modal */
        .modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.8);
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow-y: auto;
            padding: 20px;
        }

        /* Modal Styles */
        .modal-content {
            background-color: rgba(15, 23, 42, 0.95);
            border-radius: 10px;
            width: 90%;
            max-width: 600px;
            max-height: 85vh;
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 2rem;
            position: relative;
            animation: slideIn 0.3s ease;
            overflow-y: auto;
        }

        .modal-content form {
            overflow-y: auto;
            max-height: calc(85vh - 120px);
            padding-right: 10px;
        }

        .performance-modal-content,
        .export-modal-content,
        .analytics-modal-content {
            max-width: 800px;
            width: 90%;
            max-height: 85vh;
            overflow-y: auto;
        }

        .close-modal {
            position: absolute;
            top: 1rem;
            right: 1rem;
            font-size: 1.5rem;
            color: #94A3B8;
            cursor: pointer;
            transition: all var(--transition-speed) ease;
            z-index: 10;
        }

        .close-modal:hover {
            color: #FFFFFF;
        }

        .modal h3 {
            margin-bottom: 1.5rem;
            color: #38BDF8;
            position: sticky;
            top: 0;
            background-color: rgba(15, 23, 42, 0.95);
            padding: 0.5rem 0;
            z-index: 5;
        }

        /* Form controls styling */
        .form-group select,
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 0.75rem 1rem;
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            background-color: rgba(255, 255, 255, 0.05);
            color: #FFFFFF;
            font-size: 1rem;
            transition: all var(--transition-speed) ease;
        }

        .form-group select:focus,
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #38BDF8;
            box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.3);
        }

        .form-group select {
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%2394A3B8' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 1rem center;
            background-size: 1em;
            padding-right: 2.5rem;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 1rem;
            margin-top: 2rem;
        }

        /* Export Modal Styles */
        .export-options {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .export-option {
            position: relative;
        }

        .export-option input[type="radio"] {
            position: absolute;
            opacity: 0;
            width: 0;
            height: 0;
        }

        .export-option label {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1.5rem;
            background-color: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            cursor: pointer;
            transition: all var(--transition-speed) ease;
        }

        .export-option label:hover {
            background-color: rgba(255, 255, 255, 0.05);
        }

        .export-option input[type="radio"]:checked+label {
            background-color: rgba(56, 189, 248, 0.1);
            border-color: #38BDF8;
        }

        .export-option i {
            font-size: 2rem;
            color: #38BDF8;
        }

        .export-option h4 {
            margin-bottom: 0.25rem;
        }

        .export-option p {
            font-size: 0.8rem;
            color: #94A3B8;
        }

        .export-date-range {
            background-color: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        .date-range-inputs {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        /* Performance metrics grid */
        .performance-metrics-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
            margin-bottom: 1rem;
        }

        /* Analytics Modal Scroll Fixes */
        .analytics-overview,
        .analytics-charts,
        .analytics-tips {
            margin-bottom: 2rem;
        }

        /* Responsive adjustments for modals */
        @media (max-width: 768px) {
            .modal-content {
                width: 95%;
                padding: 1.5rem;
                max-height: 90vh;
            }

            .performance-metrics-grid {
                grid-template-columns: 1fr;
            }

            .date-range-inputs {
                grid-template-columns: 1fr;
            }

            .form-actions {
                flex-direction: column;
            }

            .form-actions button {
                width: 100%;
            }
        }

        /* View message styles */
        .view-message {
            grid-column: 1 / -1;
            padding: 3rem;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1rem;
        }

        .view-message p {
            margin-bottom: 1rem;
            color: #94A3B8;
        }

        .empty-message {
            padding: 2rem 0;
            text-align: center;
            color: #94A3B8;
        }

        /* Additional planner styles */
        .more-indicator {
            font-size: 0.7rem;
            color: #94A3B8;
            text-align: center;
            margin-top: 0.5rem;
            background-color: rgba(255, 255, 255, 0.05);
            padding: 0.2rem;
            border-radius: 4px;
        }

        /* Responsive adjustments for content planner */
        @media (max-width: 768px) {
            .planner-controls {
                flex-direction: column;
                align-items: stretch;
            }

            .date-navigation {
                justify-content: center;
            }

            .view-options {
                justify-content: center;
            }

            .calendar-grid {
                grid-template-columns: repeat(1, 1fr);
            }

            .weekdays-header {
                display: none;
            }

            .calendar-day {
                min-height: auto;
                padding: 1rem;
            }

            .day-header {
                margin-bottom: 1rem;
            }

            .add-content {
                opacity: 1;
            }
        }

        /* Week View Styles */
        .week-header {
            grid-column: 1 / -1;
            padding: 1rem 0;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            background-color: rgba(15, 23, 42, 0.5);
            margin-bottom: 1rem;
        }

        .week-header h4 {
            margin: 0;
            color: #38BDF8;
        }

        .week-day-container {
            display: flex;
            flex-direction: column;
            min-height: 150px;
            background-color: rgba(255, 255, 255, 0.02);
            border-radius: 8px;
            margin-bottom: 1rem;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .week-day-container.today {
            background-color: rgba(56, 189, 248, 0.05);
            border-color: rgba(56, 189, 248, 0.2);
        }

        .week-day-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem 1rem;
            background-color: rgba(15, 23, 42, 0.7);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .week-day-name {
            font-weight: 600;
            color: #FFFFFF;
        }

        .week-day-date {
            width: 28px;
            height: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            margin-right: auto;
            margin-left: 0.5rem;
        }

        .week-add-btn {
            opacity: 1;
            width: 24px;
            height: 24px;
        }

        .week-day-content {
            flex: 1;
            padding: 0.75rem;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            overflow-y: auto;
            max-height: 250px;
        }

        .week-content-item {
            padding: 0.75rem;
            border-radius: 6px;
            cursor: pointer;
            transition: all var(--transition-speed) ease;
        }

        .week-content-item:hover {
            transform: translateY(-2px);
        }

        .week-item-title {
            font-weight: 600;
            margin-bottom: 0.25rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .week-item-meta {
            font-size: 0.75rem;
            color: #94A3B8;
        }

        .empty-day-indicator {
            text-align: center;
            padding: 1rem;
            color: #94A3B8;
            font-size: 0.85rem;
            font-style: italic;
        }

        /* List View Styles */
        .list-month-selector {
            grid-column: 1 / -1;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem;
            background-color: rgba(15, 23, 42, 0.5);
            border-radius: 8px;
            margin-bottom: 1rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .list-month-selector h4 {
            margin: 0;
            color: #38BDF8;
        }

        .list-filters {
            display: flex;
            gap: 0.75rem;
            align-items: center;
        }

        .list-filters select {
            padding: 0.5rem;
            border-radius: 6px;
            background-color: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #FFFFFF;
        }

        .list-today-button {
            background-color: rgba(56, 189, 248, 0.1);
            color: #38BDF8;
            border: 1px solid rgba(56, 189, 248, 0.3);
            border-radius: 6px;
            padding: 0.5rem 1rem;
            cursor: pointer;
            transition: all var(--transition-speed) ease;
        }

        .list-today-button:hover {
            background-color: rgba(56, 189, 248, 0.2);
        }

        .list-container {
            grid-column: 1 / -1;
        }

        .list-date-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem 1rem;
            background-color: rgba(15, 23, 42, 0.7);
            border-radius: 6px 6px 0 0;
            margin-top: 1rem;
        }

        .list-date-header.today {
            background-color: rgba(56, 189, 248, 0.15);
            border-left: 3px solid #38BDF8;
        }

        .list-date {
            font-weight: 600;
        }

        .list-add-btn {
            background: transparent;
            color: #94A3B8;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.85rem;
            transition: all var(--transition-speed) ease;
        }

        .list-add-btn:hover {
            color: #38BDF8;
        }

        .list-date-items {
            background-color: rgba(255, 255, 255, 0.02);
            border-radius: 0 0 6px 6px;
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-top: none;
            margin-bottom: 1rem;
        }

        .list-content-item {
            display: flex;
            align-items: flex-start;
            padding: 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            transition: all var(--transition-speed) ease;
        }

        .list-content-item:last-child {
            border-bottom: none;
        }

        .list-content-item:hover {
            background-color: rgba(255, 255, 255, 0.03);
        }

        .list-item-icon {
            width: 36px;
            height: 36px;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
            flex-shrink: 0;
        }

        .blog-icon {
            background-color: rgba(99, 102, 241, 0.15);
            color: #6366f1;
        }

        .social-icon {
            background-color: rgba(239, 68, 68, 0.15);
            color: #ef4444;
        }

        .email-icon {
            background-color: rgba(16, 185, 129, 0.15);
            color: #10b981;
        }

        .video-icon {
            background-color: rgba(245, 158, 11, 0.15);
            color: #f59e0b;
        }

        .list-item-details {
            flex: 1;
        }

        .list-item-title {
            font-weight: 600;
            margin-bottom: 0.25rem;
        }

        .list-item-description {
            font-size: 0.85rem;
            color: #94A3B8;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            line-clamp: 2;
            /* Standard property for future compatibility */
            -webkit-box-orient: vertical;
            overflow: hidden;
            line-height: 1.4;
        }

        .list-item-actions {
            display: flex;
            gap: 0.5rem;
            margin-left: 1rem;
        }

        .list-edit-btn,
        .list-delete-btn {
            width: 30px;
            height: 30px;
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: transparent;
            border: none;
            color: #94A3B8;
            cursor: pointer;
            transition: all var(--transition-speed) ease;
        }

        .list-edit-btn:hover {
            background-color: rgba(56, 189, 248, 0.1);
            color: #38BDF8;
        }

        .list-delete-btn:hover {
            background-color: rgba(239, 68, 68, 0.1);
            color: #EF4444;
        }

        .list-empty-message {
            padding: 2rem;
            text-align: center;
            background-color: rgba(255, 255, 255, 0.02);
            border-radius: 6px;
            margin-top: 1rem;
        }

        .add-new-content-button {
            background-color: rgba(56, 189, 248, 0.1);
            color: #38BDF8;
            border: 1px solid rgba(56, 189, 248, 0.3);
            border-radius: 50px;
            padding: 0.75rem 1.5rem;
            margin-top: 1rem;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
            transition: all var(--transition-speed) ease;
        }

        .add-new-content-button:hover {
            background-color: rgba(56, 189, 248, 0.2);
            transform: translateY(-2px);
        }

        /* Template Button Styles */
        .template-button {
            background-color: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #94A3B8;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            cursor: pointer;
            transition: all var(--transition-speed) ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.9rem;
            margin-top: 0.5rem;
        }

        .template-button:hover {
            background-color: rgba(56, 189, 248, 0.1);
            color: #38BDF8;
            border-color: rgba(56, 189, 248, 0.3);
        }

        .template-button i {
            font-size: 0.8rem;
        }

        /* Responsive adjustments for new views */
        @media (max-width: 768px) {
            .list-month-selector {
                flex-direction: column;
                align-items: flex-start;
            }

            .list-filters {
                width: 100%;
                justify-content: space-between;
            }

            .list-item-actions {
                position: absolute;
                top: 0.5rem;
                right: 0.5rem;
                background-color: rgba(15, 23, 42, 0.7);
                border-radius: 4px;
                padding: 0.25rem;
            }

            .list-content-item {
                position: relative;
                padding-top: 2rem;
            }
        }

        /* Planner Action Buttons */
        .planner-actions {
            display: flex;
            gap: 0.75rem;
        }

        .action-button {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            background-color: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #FFFFFF;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            cursor: pointer;
            transition: all var(--transition-speed) ease;
            font-size: 0.9rem;
        }

        .action-button:hover {
            background-color: rgba(255, 255, 255, 0.1);
            transform: translateY(-2px);
        }

        .export-button {
            color: #38BDF8;
        }

        .analytics-button {
            color: #38BDF8;
        }

        /* Analytics Modal */
        .analytics-modal-content,
        .export-modal-content {
            max-width: 900px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
        }

        .analytics-overview {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .analytics-card {
            background-color: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            padding: 1.5rem;
            text-align: center;
            transition: all var(--transition-speed) ease;
        }

        .analytics-card:hover {
            background-color: rgba(255, 255, 255, 0.05);
            transform: translateY(-3px);
        }

        .analytics-card h4 {
            color: #94A3B8;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }

        .analytics-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: #38BDF8;
            margin-bottom: 0.25rem;
        }

        .analytics-status {
            font-size: 1.5rem;
            font-weight: 700;
            color: #10B981;
            margin-bottom: 0.25rem;
        }

        .analytics-label {
            font-size: 0.8rem;
            color: #94A3B8;
        }

        .analytics-charts {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .chart-container {
            background-color: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            padding: 1.5rem;
        }

        .chart-container h4 {
            color: #94A3B8;
            font-size: 0.9rem;
            margin-bottom: 1rem;
            text-align: center;
        }

        .chart-area {
            height: 200px;
            display: flex;
            justify-content: center;
            align-items: flex-end;
        }

        .chart-bars {
            display: flex;
            align-items: flex-end;
            justify-content: space-around;
            width: 100%;
            height: 100%;
            padding-bottom: 30px;
            position: relative;
        }

        .chart-bar {
            background: linear-gradient(to top, #2A5CAA, #3D8DF5);
            width: 30px;
            border-radius: 4px 4px 0 0;
            position: relative;
            transition: all 0.5s ease;
        }

        .chart-bar::after {
            content: attr(data-label);
            position: absolute;
            bottom: -25px;
            left: 50%;
            transform: translateX(-50%);
            font-size: 0.8rem;
            color: #94A3B8;
            white-space: nowrap;
        }

        .chart-bar::before {
            content: attr(data-value);
            position: absolute;
            top: -25px;
            left: 50%;
            transform: translateX(-50%);
            font-size: 0.8rem;
            color: #38BDF8;
        }

        .chart-legend {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-top: 1rem;
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.8rem;
        }

        .legend-color {
            width: 12px;
            height: 12px;
            border-radius: 2px;
        }

        .heatmap-calendar {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 3px;
            width: 100%;
        }

        .heatmap-cell {
            aspect-ratio: 1/1;
            border-radius: 3px;
            position: relative;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .heatmap-cell:hover {
            transform: scale(1.1);
        }

        .heatmap-cell::after {
            content: attr(data-tooltip);
            position: absolute;
            bottom: 110%;
            left: 50%;
            transform: translateX(-50%);
            background-color: rgba(15, 23, 42, 0.9);
            padding: 0.5rem;
            border-radius: 4px;
            font-size: 0.75rem;
            white-space: nowrap;
            visibility: hidden;
            opacity: 0;
            transition: all 0.3s ease;
            z-index: 10;
        }

        .heatmap-cell:hover::after {
            visibility: visible;
            opacity: 1;
        }

        .heatmap-legend {
            display: flex;
            justify-content: center;
            gap: 0.5rem;
            margin-top: 1rem;
            font-size: 0.8rem;
        }

        .heatmap-legend-item {
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        .heatmap-legend-color {
            width: 10px;
            height: 10px;
            border-radius: 2px;
        }

        .analytics-tips {
            background-color: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            padding: 1.5rem;
        }

        .analytics-tips h4 {
            color: #38BDF8;
            margin-bottom: 1rem;
        }

        .analytics-tips ul {
            padding-left: 1.5rem;
            color: #94A3B8;
        }

        .analytics-tips li {
            margin-bottom: 0.5rem;
        }

        /* Export Modal Styles */
        .export-options {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .export-option {
            position: relative;
        }

        .export-option input[type="radio"] {
            position: absolute;
            opacity: 0;
            width: 0;
            height: 0;
        }

        .export-option label {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1.5rem;
            background-color: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            cursor: pointer;
            transition: all var(--transition-speed) ease;
        }

        .export-option label:hover {
            background-color: rgba(255, 255, 255, 0.05);
        }

        .export-option input[type="radio"]:checked+label {
            background-color: rgba(56, 189, 248, 0.1);
            border-color: #38BDF8;
        }

        .export-option i {
            font-size: 2rem;
            color: #38BDF8;
        }

        .export-option h4 {
            margin-bottom: 0.25rem;
        }

        .export-option p {
            font-size: 0.8rem;
            color: #94A3B8;
        }

        .export-date-range {
            background-color: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        .export-date-range h4 {
            margin-bottom: 1rem;
            color: #38BDF8;
        }

        .date-range-inputs {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {

            .analytics-overview,
            .analytics-charts {
                grid-template-columns: 1fr;
            }

            .planner-controls {
                flex-direction: column;
            }

            .planner-actions {
                margin-top: 1rem;
                justify-content: center;
            }

            .date-range-inputs {
                grid-template-columns: 1fr;
            }
        }

        /* Performance Tracker Styles */
        .performance-tracker {
            background-color: rgba(15, 23, 42, 0.5);
        }

        .performance-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 2rem;
            position: relative;
        }

        .performance-controls {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .performance-filter {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .performance-filter select {
            padding: 0.75rem 1rem;
            border-radius: 8px;
            background-color: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #FFFFFF;
            transition: all var(--transition-speed) ease;
        }

        .performance-filter select:focus {
            outline: none;
            border-color: #38BDF8;
            box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.3);
        }

        .refresh-button {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1rem;
            border-radius: 8px;
            background-color: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #FFFFFF;
            cursor: pointer;
            transition: all var(--transition-speed) ease;
            position: relative;
            overflow: hidden;
        }

        .refresh-button:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }

        .refresh-button i {
            transition: transform 0.5s ease;
        }

        .refresh-button:hover i {
            transform: rotate(180deg);
        }

        .refresh-button::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg,
                    transparent,
                    rgba(255, 255, 255, 0.1),
                    transparent);
            transition: left 0.5s ease;
        }

        .refresh-button:hover::after {
            left: 100%;
        }

        .add-performance-btn {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
        }

        .performance-metrics {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
            transition: all 0.5s ease;
        }

        .metric-card {
            background-color: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            padding: 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            transition: all var(--transition-speed) ease;
            position: relative;
            overflow: hidden;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        .metric-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
        }

        .metric-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, #2A5CAA, #3D8DF5);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .metric-card:hover::before {
            opacity: 1;
        }

        .metric-icon {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            background-color: rgba(56, 189, 248, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: #38BDF8;
            transition: transform 0.3s ease, background-color 0.3s ease;
        }

        .metric-card:hover .metric-icon {
            transform: scale(1.1);
            background-color: rgba(56, 189, 248, 0.2);
        }

        .metric-data {
            flex: 1;
        }

        .metric-data h3 {
            font-size: 0.9rem;
            margin-bottom: 0.3rem;
            color: #94A3B8;
        }

        .metric-value {
            font-size: 1.75rem;
            font-weight: 700;
            color: #FFFFFF;
            margin-bottom: 0.2rem;
            transition: color 0.3s ease;
        }

        .metric-card:hover .metric-value {
            color: #38BDF8;
        }

        .metric-trend {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.8rem;
        }

        .metric-trend.positive {
            color: #10B981;
        }

        .metric-trend.negative {
            color: #EF4444;
        }

        .performance-charts {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(450px, 1fr));
            gap: 2rem;
        }

        .chart-wrapper {
            background-color: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            padding: 1.5rem;
            position: relative;
            overflow: hidden;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }

        .chart-wrapper:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
        }

        .chart-wrapper h3 {
            font-size: 1rem;
            margin-bottom: 1.5rem;
            color: #38BDF8;
            text-align: center;
            position: relative;
            display: inline-block;
        }

        .chart-wrapper h3::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 50%;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #2A5CAA, #3D8DF5);
            transition: width 0.3s ease, left 0.3s ease;
        }

        .chart-wrapper:hover h3::after {
            width: 100%;
            left: 0;
        }

        .performance-chart {
            height: 250px;
            width: 100%;
            display: flex;
            flex-direction: column;
        }

        .trend-chart {
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .chart-header {
            display: flex;
            justify-content: center;
            margin-bottom: 1rem;
        }

        .chart-legend {
            display: flex;
            gap: 1.5rem;
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.85rem;
            color: #94A3B8;
        }

        .legend-color {
            width: 12px;
            height: 12px;
            border-radius: 2px;
        }

        .views-color {
            background-color: #38BDF8;
        }

        .engagement-color {
            background-color: #10B981;
        }

        .chart-body {
            flex: 1;
            display: flex;
            align-items: flex-end;
            gap: 1rem;
        }

        .chart-column {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            height: 100%;
        }

        .chart-bars {
            flex: 1;
            width: 100%;
            display: flex;
            align-items: flex-end;
            justify-content: center;
            gap: 4px;
        }

        .chart-bar {
            width: 20px;
            border-radius: 4px 4px 0 0;
            transition: all 0.5s ease;
            position: relative;
            overflow: hidden;
        }

        .chart-bar::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.1);
            transform: translateY(100%);
            transition: transform 0.3s ease;
        }

        .chart-bar:hover::before {
            transform: translateY(0);
        }

        .views-bar {
            background-color: #38BDF8;
        }

        .engagement-bar {
            background-color: #10B981;
        }

        .chart-label {
            font-size: 0.7rem;
            color: #94A3B8;
            margin-top: 0.5rem;
        }

        .type-comparison-chart {
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .type-section {
            margin-bottom: 1.5rem;
            padding: 0.75rem;
            border-radius: 8px;
            background-color: rgba(255, 255, 255, 0.02);
            transition: all 0.3s ease;
        }

        .type-section:hover {
            background-color: rgba(255, 255, 255, 0.05);
            transform: translateX(5px);
        }

        .type-label {
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .type-metrics {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.5rem;
        }

        .type-metric {
            display: flex;
            flex-direction: column;
        }

        .metric-label {
            font-size: 0.8rem;
            color: #94A3B8;
            margin-bottom: 0.2rem;
        }

        .engagement-bar-container {
            height: 8px;
            background-color: rgba(255, 255, 255, 0.05);
            border-radius: 4px;
            overflow: hidden;
        }

        .engagement-bar {
            height: 100%;
            background: linear-gradient(90deg, #2A5CAA, #3D8DF5);
            border-radius: 4px;
            transform-origin: left;
            transform: scaleX(0);
            animation: scaleBar 1s forwards ease-out;
        }

        @keyframes scaleBar {
            from {
                transform: scaleX(0);
            }

            to {
                transform: scaleX(1);
            }
        }

        .top-content {
            background-color: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            padding: 1.5rem;
        }

        .top-content h3 {
            margin-bottom: 1.5rem;
            color: #38BDF8;
            text-align: center;
        }

        .tab-controls {
            display: flex;
            justify-content: center;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            padding-bottom: 1rem;
        }

        .tab-button {
            background-color: transparent;
            border: none;
            color: #94A3B8;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            cursor: pointer;
            transition: all var(--transition-speed) ease;
            position: relative;
            overflow: hidden;
        }

        .tab-button:hover {
            background-color: rgba(255, 255, 255, 0.05);
            color: #FFFFFF;
        }

        .tab-button::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 2px;
            background-color: #38BDF8;
            transition: width 0.3s ease, left 0.3s ease;
        }

        .tab-button:hover::after,
        .tab-button.active::after {
            width: 100%;
            left: 0;
        }

        .tab-button.active {
            background-color: rgba(56, 189, 248, 0.1);
            color: var (--accent-color);
        }

        .top-content-list {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .top-content-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem;
            background-color: rgba(255, 255, 255, 0.05);
            border-radius: 8px;
            transition: all var(--transition-speed) ease;
            transform: translateX(-20px);
            opacity: 0;
            animation: slideInFromLeft 0.5s forwards;
            animation-delay: calc(var(--item-index) * 0.1s);
        }

        .top-content-item:hover {
            background-color: rgba(255, 255, 255, 0.08);
            transform: translateY(-2px);
        }

        @keyframes slideInFromLeft {
            0% {
                transform: translateX(-20px);
                opacity: 0;
            }

            100% {
                transform: translateX(0);
                opacity: 1;
            }
        }

        .content-rank {
            width: 30px;
            height: 30px;
            background-color: rgba(56, 189, 248, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: #38BDF8;
            transition: all 0.3s ease;
        }

        .top-content-item:hover .content-rank {
            transform: scale(1.1);
            background-color: rgba(56, 189, 248, 0.4);
        }

        .content-info {
            flex: 1;
        }

        .content-title {
            font-weight: 600;
            margin-bottom: 0.3rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 300px;
        }

        .content-meta {
            display: flex;
            gap: 1rem;
            color: #94A3B8;
            font-size: 0.8rem;
        }

        .content-metric {
            text-align: right;
        }

        .performance-metrics-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
        }

        .no-data-message {
            text-align: center;
            padding: 2rem;
            color: #94A3B8;
            font-style: italic;
        }

        /* Toast notifications */
        .toast-notification {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background-color: rgba(15, 23, 42, 0.9);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            padding: 1rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            z-index: 2000;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
            transform: translateY(100px);
            opacity: 0;
            transition: all 0.3s ease;
        }

        .toast-notification.show {
            transform: translateY(0);
            opacity: 1;
        }

        .toast-success {
            border-left: 4px solid #10B981;
        }

        .toast-info {
            border-left: 4px solid #38BDF8;
        }

        .toast-error {
            border-left: 4px solid #EF4444;
        }

        .toast-icon {
            font-size: 1.5rem;
        }

        .toast-success .toast-icon {
            color: #10B981;
        }

        .toast-info .toast-icon {
            color: #38BDF8;
        }

        .toast-error .toast-icon {
            color: #EF4444;
        }

        .toast-message {
            font-size: 0.9rem;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .performance-controls {
                flex-direction: column;
                align-items: stretch;
            }

            .performance-filter {
                flex-direction: column;
                align-items: stretch;
            }

            .performance-charts {
                grid-template-columns: 1fr;
            }

            .performance-metrics-grid {
                grid-template-columns: 1fr;
            }

            .content-title {
                max-width: 200px;
            }

            .content-meta {
                flex-direction: column;
                gap: 0.3rem;
            }
        }
    </style>
</head>

<body>
    <header>
        <div class="logo-container">
            <h1 class="logo">TheyCal<span class="logo-dot">.</span></h1>
        </div>
        <nav>
            <ul>
                <li><a href="#generator">Generator</a></li>
                <li><a href="#planner">Planner</a></li>
                <li><a href="#performance">Performance</a></li>
                <li><a href="#roadmap">Roadmap</a></li>
                <li><a href="#blog">Blog</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
        </nav>
    </header>

    <section class="hero">
        <div class="hero-content">
            <h1>Transform Your Content Strategy with AI</h1>
            <p>Generate SEO-optimized content, visualize your content roadmap, and scale your business with TheyCal.</p>
            <a href="#generator" class="cta-button">Get Started</a>
        </div>
    </section>

    <section id="generator" class="content-generator">
        <h2>AI Content Generator</h2>
        <div class="generator-container">
            <div class="input-container">
                <textarea id="user-query" placeholder="Enter your topic, keywords or a specific query..."></textarea>
                <button id="generate-btn" class="generate-button">Generate Now</button>
            </div>
            <div class="output-container">
                <div class="loading-indicator hidden">
                    <div class="spinner"></div>
                    <p>Generating content...</p>
                </div>
                <div class="result-container">
                    <h3 id="generated-title">Your AI-Generated Content Will Appear Here</h3>
                    <div id="generated-content">
                        <p>Enter your query and click "Generate Now" to create SEO-optimized content.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Content Planner Section -->
    <section id="planner" class="content-planner">
        <h2>Content Planning Calendar</h2>
        <div class="planner-container">
            <div class="planner-controls">
                <div class="date-navigation">
                    <button id="prev-month" class="nav-button"><i class="fas fa-chevron-left"></i></button>
                    <h3 id="current-month">June 2023</h3>
                    <button id="next-month" class="nav-button"><i class="fas fa-chevron-right"></i></button>
                </div>
                <div class="view-options">
                    <button class="view-btn active" data-view="month">Month</button>
                    <button class="view-btn" data-view="week">Week</button>
                    <button class="view-btn" data-view="list">List</button>
                </div>
                <div class="planner-actions">
                    <button id="export-calendar" class="action-button export-button">
                        <i class="fas fa-file-export"></i> Export Calendar
                    </button>
                    <button id="view-analytics" class="action-button analytics-button">
                        <i class="fas fa-chart-pie"></i> Analytics
                    </button>
                </div>
            </div>

            <div class="calendar-container">
                <div class="weekdays-header">
                    <div>Sun</div>
                    <div>Mon</div>
                    <div>Tue</div>
                    <div>Wed</div>
                    <div>Thu</div>
                    <div>Fri</div>
                    <div>Sat</div>
                </div>
                <div id="calendar-grid" class="calendar-grid">
                    <!-- Calendar days will be generated here -->
                </div>
            </div>

            <div class="content-schedule">
                <h3>Upcoming Content</h3>
                <div id="scheduled-content" class="scheduled-items">
                    <!-- Scheduled content items will appear here -->
                </div>
            </div>
        </div>

        <!-- Content planning modal -->
        <div id="planning-modal" class="modal hidden">
            <div class="modal-content">
                <span class="close-modal">&times;</span>
                <h3>Schedule Content</h3>
                <form id="schedule-form">
                    <div class="form-group">
                        <label for="content-title">Content Title</label>
                        <input type="text" id="content-title" required>
                    </div>
                    <div class="form-group">
                        <label for="content-date">Publication Date</label>
                        <input type="date" id="content-date" required>
                    </div>
                    <div class="form-group">
                        <label for="content-type">Content Type</label>
                        <select id="content-type" required>
                            <option value="blog">Blog Post</option>
                            <option value="social">Social Media</option>
                            <option value="email">Email Newsletter</option>
                            <option value="video">Video Content</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="content-description">Industry/Notes (helps with idea generation)</label>
                        <textarea id="content-description"
                            placeholder="Enter your industry or specific topics to get better AI suggestions..."></textarea>
                    </div>
                    <div class="form-actions">
                        <button type="button" id="generate-ideas-btn" class="secondary-button">Generate Ideas</button>
                        <button type="submit" class="primary-button">Schedule</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Analytics Modal -->
        <div id="analytics-modal" class="modal hidden">
            <div class="modal-content analytics-modal-content">
                <span class="close-modal">&times;</span>
                <h3>Content Analytics Dashboard</h3>

                <div class="analytics-overview">
                    <div class="analytics-card">
                        <h4>Total Content</h4>
                        <div class="analytics-number" id="total-content-count">0</div>
                        <div class="analytics-label">pieces planned</div>
                    </div>

                    <div class="analytics-card">
                        <h4>This Month</h4>
                        <div class="analytics-number" id="month-content-count">0</div>
                        <div class="analytics-label">pieces of content</div>
                    </div>

                    <div class="analytics-card">
                        <h4>Average</h4>
                        <div class="analytics-number" id="avg-weekly-content">0</div>
                        <div class="analytics-label">pieces per week</div>
                    </div>

                    <div class="analytics-card">
                        <h4>Content Health</h4>
                        <div class="analytics-status" id="content-health-status">Good</div>
                        <div class="analytics-label" id="content-health-label">Well distributed</div>
                    </div>
                </div>

                <div class="analytics-charts">
                    <div class="chart-container">
                        <h4>Content Distribution</h4>
                        <div id="content-type-chart" class="chart-area">
                            <div class="chart-bars"></div>
                            <div class="chart-legend"></div>
                        </div>
                    </div>

                    <div class="chart-container">
                        <h4>Content Calendar Heatmap</h4>
                        <div id="content-heatmap" class="chart-area">
                            <div class="heatmap-calendar"></div>
                        </div>
                    </div>
                </div>

                <div class="analytics-tips">
                    <h4>Content Strategy Insights</h4>
                    <ul id="analytics-insights">
                        <li>Start adding content to see personalized insights</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Export Format Modal -->
        <div id="export-modal" class="modal hidden">
            <div class="modal-content export-modal-content">
                <span class="close-modal close-export-modal">&times;</span>
                <h3>Export Content Calendar</h3>

                <div class="export-options">
                    <div class="export-option">
                        <input type="radio" id="export-csv" name="export-format" value="csv" checked>
                        <label for="export-csv">
                            <i class="fas fa-file-csv"></i>
                            <div>
                                <h4>CSV Format</h4>
                                <p>Export as a spreadsheet compatible file</p>
                            </div>
                        </label>
                    </div>

                    <div class="export-option">
                        <input type="radio" id="export-json" name="export-format" value="json">
                        <label for="export-json">
                            <i class="fas fa-file-code"></i>
                            <div>
                                <h4>JSON Format</h4>
                                <p>Export as a structured data file</p>
                            </div>
                        </label>
                    </div>
                </div>

                <div class="export-date-range">
                    <h4>Date Range</h4>
                    <div class="date-range-inputs">
                        <div class="form-group">
                            <label for="export-start-date">Start Date</label>
                            <input type="date" id="export-start-date" required>
                        </div>
                        <div class="form-group">
                            <label for="export-end-date">End Date</label>
                            <input type="date" id="export-end-date" required>
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="button" class="secondary-button close-export-modal">Cancel</button>
                    <button type="button" id="confirm-export" class="primary-button">Export</button>
                </div>
            </div>
        </div>
    </section>

    <!-- Performance Tracking Section -->
    <section id="performance" class="performance-tracker">
        <h2>Content Performance Tracking</h2>
        <div class="performance-container">
            <div class="performance-controls">
                <div class="performance-filter">
                    <select id="performance-time-range">
                        <option value="30">Last 30 Days</option>
                        <option value="90">Last 90 Days</option>
                        <option value="180">Last 180 Days</option>
                        <option value="365">Last Year</option>
                        <option value="all">All Time</option>
                    </select>
                    <select id="performance-content-type">
                        <option value="all">All Content Types</option>
                        <option value="blog">Blog Posts</option>
                        <option value="social">Social Media</option>
                        <option value="email">Emails</option>
                        <option value="video">Videos</option>
                    </select>
                    <button id="refresh-performance" class="refresh-button">
                        <i class="fas fa-sync-alt"></i> Refresh
                    </button>
                </div>
                <button id="add-performance" class="primary-button add-performance-btn">
                    <i class="fas fa-chart-line"></i> Add Performance Data
                </button>
            </div>

            <div class="performance-metrics">
                <div class="metric-card">
                    <div class="metric-icon">
                        <i class="fas fa-eye"></i>
                    </div>
                    <div class="metric-data">
                        <h3>Total Views</h3>
                        <div class="metric-value" id="total-views">0</div>
                        <div class="metric-trend positive">
                            <i class="fas fa-arrow-up"></i>
                            <span id="views-trend">0%</span>
                        </div>
                    </div>
                </div>
                <div class="metric-card">
                    <div class="metric-icon">
                        <i class="fas fa-thumbs-up"></i>
                    </div>
                    <div class="metric-data">
                        <h3>Engagement</h3>
                        <div class="metric-value" id="total-engagement">0</div>
                        <div class="metric-trend positive">
                            <i class="fas fa-arrow-up"></i>
                            <span id="engagement-trend">0%</span>
                        </div>
                    </div>
                </div>
                <div class="metric-card">
                    <div class="metric-icon">
                        <i class="fas fa-share-alt"></i>
                    </div>
                    <div class="metric-data">
                        <h3>Shares</h3>
                        <div class="metric-value" id="total-shares">0</div>
                        <div class="metric-trend negative">
                            <i class="fas fa-arrow-down"></i>
                            <span id="shares-trend">0%</span>
                        </div>
                    </div>
                </div>
                <div class="metric-card">
                    <div class="metric-icon">
                        <i class="fas fa-comment"></i>
                    </div>
                    <div class="metric-data">
                        <h3>Comments</h3>
                        <div class="metric-value" id="total-comments">0</div>
                        <div class="metric-trend positive">
                            <i class="fas fa-arrow-up"></i>
                            <span id="comments-trend">0%</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="performance-charts">
                <div class="chart-wrapper">
                    <h3>Performance Trends</h3>
                    <div class="performance-chart" id="performance-trend-chart"></div>
                </div>
                <div class="chart-wrapper">
                    <h3>Content Type Comparison</h3>
                    <div class="performance-chart" id="content-type-performance-chart"></div>
                </div>
            </div>

            <div class="top-content">
                <h3>Top Performing Content</h3>
                <div class="tab-controls">
                    <button class="tab-button active" data-metric="views">Views</button>
                    <button class="tab-button" data-metric="engagement">Engagement</button>
                    <button class="tab-button" data-metric="shares">Shares</button>
                    <button class="tab-button" data-metric="comments">Comments</button>
                </div>
                <div class="top-content-list" id="top-content-list">
                    <!-- Top content items will be displayed here -->
                </div>
            </div>
        </div>

        <!-- Add Performance Modal -->
        <div id="performance-modal" class="modal hidden">
            <div class="modal-content performance-modal-content">
                <span class="close-modal close-performance-modal">&times;</span>
                <h3>Add Performance Data</h3>
                <form id="performance-form">
                    <div class="form-group">
                        <label for="performance-content">Select Content</label>
                        <select id="performance-content" required>
                            <!-- Content items will be populated here -->
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="performance-date">Date</label>
                        <input type="date" id="performance-date" required>
                    </div>
                    <div class="performance-metrics-grid">
                        <div class="form-group">
                            <label for="performance-views">Views</label>
                            <input type="number" id="performance-views" min="0" value="0">
                        </div>
                        <div class="form-group">
                            <label for="performance-engagement">Engagement (Likes/Reactions)</label>
                            <input type="number" id="performance-engagement" min="0" value="0">
                        </div>
                        <div class="form-group">
                            <label for="performance-shares">Shares</label>
                            <input type="number" id="performance-shares" min="0" value="0">
                        </div>
                        <div class="form-group">
                            <label for="performance-comments">Comments</label>
                            <input type="number" id="performance-comments" min="0" value="0">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="performance-notes">Notes</label>
                        <textarea id="performance-notes"
                            placeholder="Add any observations or context about this performance data..."></textarea>
                    </div>
                    <div class="form-actions">
                        <button type="button" class="secondary-button close-performance-modal">Cancel</button>
                        <button type="submit" class="primary-button">Save Data</button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <section id="roadmap" class="roadmap-visualizer">
        <h2>Dynamic Content Roadmap</h2>
        <div class="timeline-container">
            <div class="timeline-item active">
                <div class="timeline-icon"><i class="fas fa-rocket"></i></div>
                <div class="timeline-content">
                    <h3>Content Strategy</h3>
                    <p>Define your target audience and content goals</p>
                </div>
            </div>
            <div class="timeline-item">
                <div class="timeline-icon"><i class="fas fa-pen"></i></div>
                <div class="timeline-content">
                    <h3>Content Creation</h3>
                    <p>Generate SEO-optimized content at scale</p>
                </div>
            </div>
            <div class="timeline-item">
                <div class="timeline-icon"><i class="fas fa-bullhorn"></i></div>
                <div class="timeline-content">
                    <h3>Content Distribution</h3>
                    <p>Publish and promote across channels</p>
                </div>
            </div>
            <div class="timeline-item">
                <div class="timeline-icon"><i class="fas fa-chart-line"></i></div>
                <div class="timeline-content">
                    <h3>Analytics & Optimization</h3>
                    <p>Measure performance and refine strategy</p>
                </div>
            </div>
        </div>
    </section>

    <section id="blog" class="daily-blog">
        <h2>Daily Content Insights</h2>
        <div class="category-filter">
            <button class="category-btn active" data-category="all">All</button>
            <button class="category-btn" data-category="marketing">Marketing</button>
            <button class="category-btn" data-category="sales">Sales</button>
            <button class="category-btn" data-category="profile">Profile</button>
        </div>
        <div class="blog-container">
            <!-- Blog posts will be dynamically loaded here -->
        </div>
    </section>

    <section id="contact" class="contact-form">
        <h2>Custom Content Solutions</h2>
        <div class="form-container">
            <form id="proposal-form">
                <div class="form-group">
                    <label for="name">Name</label>
                    <input type="text" id="name" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" required>
                </div>
                <div class="form-group">
                    <label for="business-type">Business Type</label>
                    <select id="business-type">
                        <option value="ecommerce">E-commerce</option>
                        <option value="saas">SaaS</option>
                        <option value="local">Local Business</option>
                        <option value="content">Content Creator</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="content-needs">Content Needs</label>
                    <textarea id="content-needs"
                        placeholder="Describe your specific content requirements..."></textarea>
                </div>
                <button type="submit" class="submit-button">Request Proposal</button>
            </form>
        </div>
    </section>

    <footer>
        <div class="footer-content">
            <div class="footer-logo">
                <h2>TheyCal<span class="logo-dot">.</span></h2>
                <p>Transforming content strategies with AI</p>
            </div>
            <div class="footer-links">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="#generator">Generator</a></li>
                    <li><a href="#planner">Planner</a></li>
                    <li><a href="#roadmap">Roadmap</a></li>
                    <li><a href="#blog">Blog</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </div>
            <div class="footer-social">
                <h3>Connect With Us</h3>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-linkedin"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2023 TheyCal. All rights reserved.</p>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="js/main.js"></script>
    <script src="js/script.js"></script>

    <script>
        /**
 * Theycal API Integration Module
 * Handles interaction with the Gemini API
 */

        // API configuration
        const API_CONFIG = {
            key: "AIzaSyDa68SUAONKgjjGNL4hXBKJTd36zHkqwPA", // Use the key from script.js
            endpoint: "https://generativelanguage.googleapis.com/v1/models/gemini-pro:generateContent",
            backupEndpoint: "https://generativelanguage.googleapis.com/v1beta/models/gemini-pro:generateContent"
        };

        /**
         * Generate content using Gemini API
         * @param {string} query - The user's query
         * @returns {Promise<Object>} - The generated content or error
         */
        async function generateContentWithGemini(query) {
            console.log("Generating content for:", query);

            // Create the prompt for the API
            const prompt = `Generate an SEO-optimized article about "${query}".
    
    Structure:
    1. Start with an engaging title (use the format "Title: Your Title Here")
    2. Write about 250 words of informative content
    3. Organize content into 3-4 paragraphs
    4. Include relevant keywords for "${query}"`;

            const requestBody = {
                contents: [{
                    parts: [{
                        text: prompt
                    }]
                }]
            };

            try {
                // Try primary endpoint
                console.log("Trying primary endpoint...");
                const response = await fetch(`${API_CONFIG.endpoint}?key=${API_CONFIG.key}`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(requestBody)
                });

                if (!response.ok) {
                    throw new Error(`API request failed with status ${response.status}`);
                }

                const data = await response.json();
                return {
                    success: true,
                    data: data
                };
            } catch (primaryError) {
                console.error("Primary endpoint error:", primaryError);

                // Try backup endpoint if primary fails
                try {
                    console.log("Trying backup endpoint...");
                    const backupResponse = await fetch(`${API_CONFIG.backupEndpoint}?key=${API_CONFIG.key}`, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify(requestBody)
                    });

                    if (!backupResponse.ok) {
                        throw new Error(`Backup API request failed with status ${backupResponse.status}`);
                    }

                    const backupData = await backupResponse.json();
                    return {
                        success: true,
                        data: backupData
                    };
                } catch (backupError) {
                    console.error("Backup endpoint error:", backupError);
                    throw new Error("All API endpoints failed");
                }
            }
        }

        /**
         * Generate content ideas for different content types
         * @param {string} contentType - Type of content (blog, social, email, video)
         * @param {string} industry - Optional industry context
         * @returns {Promise<Object>} - Generated content ideas
         */
        async function generateContentIdeasWithGemini(contentType, industry = 'general') {
            const promptTemplates = {
                blog: `Generate 5 compelling blog post title ideas for ${industry} industry. 
               Each should be attention-grabbing and SEO-friendly. 
               Format as a numbered list without descriptions.`,

                social: `Generate 5 engaging social media post ideas for ${industry} industry.
                These should be attention-grabbing and encourage engagement.
                Format as a numbered list without descriptions.`,

                email: `Generate 5 effective email subject lines and topics for ${industry} industry newsletters.
               These should have high open rates and provide value to subscribers.
               Format as a numbered list without descriptions.`,

                video: `Generate 5 engaging video content ideas for ${industry} industry.
               These should be visual, attention-grabbing, and provide value to viewers.
               Format as a numbered list without descriptions.`
            };

            const prompt = promptTemplates[contentType] || promptTemplates.blog;

            const requestBody = {
                contents: [{
                    parts: [{
                        text: prompt
                    }]
                }],
                generationConfig: {
                    temperature: 0.8,
                    topP: 0.9,
                    topK: 40
                }
            };

            try {
                // Try primary endpoint
                console.log("Generating content ideas for:", contentType);
                const response = await fetch(`${API_CONFIG.endpoint}?key=${API_CONFIG.key}`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(requestBody)
                });

                if (!response.ok) {
                    throw new Error(`API request failed with status ${response.status}`);
                }

                const data = await response.json();
                return {
                    success: true,
                    data: data,
                    contentType: contentType
                };
            } catch (error) {
                console.error("Content idea generation error:", error);
                throw error;
            }
        }

        /**
         * Parse the response from Gemini API
         * @param {Object} apiResponse - The response from the API
         * @returns {Object} - Parsed title and content
         */
        function parseGeminiResponse(apiResponse) {
            if (!apiResponse.candidates || apiResponse.candidates.length === 0 ||
                !apiResponse.candidates[0].content || !apiResponse.candidates[0].content.parts) {
                throw new Error("Invalid API response structure");
            }

            const text = apiResponse.candidates[0].content.parts[0].text;

            // Extract title and content
            const titleMatch = text.match(/^(?:Title:\s*)?(.+?)(?:\n|$)/i);
            const title = titleMatch ? titleMatch[1].trim() : null;

            // Get content after title
            let content = text;
            if (title && text.includes(title)) {
                content = text.substring(text.indexOf(title) + title.length).trim();
            }

            return {
                title: title || "Article",
                content: content || text
            };
        }

        /**
         * Parse content ideas from Gemini API response
         * @param {Object} apiResponse - The response from the API
         * @returns {Array} - Array of content ideas
         */
        function parseContentIdeas(apiResponse) {
            if (!apiResponse.candidates || apiResponse.candidates.length === 0 ||
                !apiResponse.candidates[0].content || !apiResponse.candidates[0].content.parts) {
                throw new Error("Invalid API response structure");
            }

            const text = apiResponse.candidates[0].content.parts[0].text;

            // Extract numbered list items
            const ideas = [];
            const lines = text.split('\n');

            for (const line of lines) {
                const trimmedLine = line.trim();
                // Match numbered items or bullet points
                if (/^(\d+[\.\):]|[\*\-•])/.test(trimmedLine)) {
                    // Remove the numbering/bullet and any leading/trailing whitespace
                    const idea = trimmedLine.replace(/^(\d+[\.\):]|[\*\-•])\s*/, '').trim();
                    if (idea) {
                        ideas.push(idea);
                    }
                } else if (trimmedLine && !trimmedLine.startsWith('Here') && !trimmedLine.includes('ideas')) {
                    // Include non-empty lines that don't seem like introductory text
                    ideas.push(trimmedLine);
                }
            }

            return ideas.slice(0, 5); // Return at most 5 ideas
        }

        // Export functions for use in other files
        window.GeminiAPI = {
            generate: generateContentWithGemini,
            parse: parseGeminiResponse,
            generateIdeas: generateContentIdeasWithGemini,
            parseIdeas: parseContentIdeas
        };

    </script>

    <script>
        // Theycal AI Content Platform - Main JavaScript

        // Updated Gemini API Integration with proper endpoints
        const GEMINI_API_KEY = "AIzaSyDa68SUAONKgjjGNL4hXBKJTd36zHkqwPA";
        const GEMINI_API_URL = "https://generativelanguage.googleapis.com/v1beta/models/gemini-pro:generateContent";

        // DOM Elements
        const userQueryInput = document.getElementById('user-query');
        const generateBtn = document.getElementById('generate-btn');
        const loadingIndicator = document.querySelector('.loading-indicator');
        const generatedTitle = document.getElementById('generated-title');
        const generatedContent = document.getElementById('generated-content');
        const proposalForm = document.getElementById('proposal-form');
        const categoryButtons = document.querySelectorAll('.category-btn');
        const blogContainer = document.querySelector('.blog-container');
        const timelineItems = document.querySelectorAll('.timeline-item');

        // DOM Elements for Content Planner
        const prevMonthBtn = document.getElementById('prev-month');
        const nextMonthBtn = document.getElementById('next-month');
        const currentMonthDisplay = document.getElementById('current-month');
        const calendarGrid = document.getElementById('calendar-grid');
        const viewButtons = document.querySelectorAll('.view-btn');
        const planningModal = document.getElementById('planning-modal');
        const closeModalBtn = document.querySelector('.close-modal');
        const scheduleForm = document.getElementById('schedule-form');
        const generateIdeasBtn = document.getElementById('generate-ideas-btn');
        const scheduledContentContainer = document.getElementById('scheduled-content');

        // DOM Elements for Analytics and Export
        const exportCalendarBtn = document.getElementById('export-calendar');
        const viewAnalyticsBtn = document.getElementById('view-analytics');
        const analyticsModal = document.getElementById('analytics-modal');
        const exportModal = document.getElementById('export-modal');
        const closeAnalyticsModalBtn = analyticsModal?.querySelector('.close-modal');
        const closeExportModalBtn = exportModal?.querySelector('.close-export-modal');
        const confirmExportBtn = document.getElementById('confirm-export');
        const exportStartDate = document.getElementById('export-start-date');
        const exportEndDate = document.getElementById('export-end-date');

        // DOM Elements for Performance Tracking
        const addPerformanceBtn = document.getElementById('add-performance');
        const performanceModal = document.getElementById('performance-modal');
        const performanceForm = document.getElementById('performance-form');
        const performanceContentSelect = document.getElementById('performance-content');
        const performanceTimeRange = document.getElementById('performance-time-range');
        const performanceContentType = document.getElementById('performance-content-type');
        const refreshPerformanceBtn = document.getElementById('refresh-performance');
        const totalViewsElement = document.getElementById('total-views');
        const totalEngagementElement = document.getElementById('total-engagement');
        const totalSharesElement = document.getElementById('total-shares');
        const totalCommentsElement = document.getElementById('total-comments');
        const viewsTrendElement = document.getElementById('views-trend');
        const engagementTrendElement = document.getElementById('engagement-trend');
        const sharesTrendElement = document.getElementById('shares-trend');
        const commentsTrendElement = document.getElementById('comments-trend');
        const topContentList = document.getElementById('top-content-list');
        const tabButtons = document.querySelectorAll('.tab-button');
        const closePerformanceModalBtn = performanceModal?.querySelector('.close-modal');
        const closePerformanceFormBtn = performanceModal?.querySelector('.close-performance-modal');

        // Performance data structure
        let performanceData = JSON.parse(localStorage.getItem('performanceData')) || [];

        // Content Planning Variables
        let currentDate = new Date();
        let currentView = 'month';
        let contentPlan = JSON.parse(localStorage.getItem('contentPlan')) || [];

        // Initialize the application
        document.addEventListener('DOMContentLoaded', () => {
            initEventListeners();
            loadBlogPosts('all');
            animateTimeline();
            initContentPlanner();
            initializeContentTemplates();
            initAnalyticsAndExport();
            initPerformanceTracking(); // Add this line to initialize performance tracking
        });

        // Setup event listeners
        function initEventListeners() {
            // Content generator
            generateBtn.addEventListener('click', generateContent);

            // Category filter buttons
            categoryButtons.forEach(button => {
                button.addEventListener('click', () => {
                    const category = button.getAttribute('data-category');
                    categoryButtons.forEach(btn => btn.classList.remove('active'));
                    button.classList.add('active');
                    loadBlogPosts(category);
                });
            });

            // Proposal form submission
            proposalForm.addEventListener('submit', handleProposalSubmit);

            // Smooth scroll for navigation links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    const targetId = this.getAttribute('href');
                    const targetElement = document.querySelector(targetId);

                    if (targetElement) {
                        window.scrollTo({
                            top: targetElement.offsetTop - 100,
                            behavior: 'smooth'
                        });
                    }
                });
            });
        }

        // Animate the roadmap timeline
        function animateTimeline() {
            // Initial animation for first item
            setTimeout(() => {
                timelineItems[0].classList.add('active');
            }, 500);

            // Animate subsequent items on scroll
            window.addEventListener('scroll', () => {
                const roadmapSection = document.querySelector('.roadmap-visualizer');
                if (!roadmapSection) return;

                const sectionTop = roadmapSection.getBoundingClientRect().top;
                const windowHeight = window.innerHeight;

                if (sectionTop < windowHeight / 2) {
                    timelineItems.forEach((item, index) => {
                        setTimeout(() => {
                            item.classList.add('active');
                        }, 500 * index);
                    });
                }
            });
        }

        // Generate content using Gemini API with improved error handling
        async function generateContent() {
            const userQuery = userQueryInput.value.trim();

            if (!userQuery) {
                alert('Please enter a topic or keywords to generate content.');
                return;
            }

            // Show loading indicator
            loadingIndicator.classList.remove('hidden');

            try {
                console.log("Starting content generation for query:", userQuery);

                // First try with the API
                const success = await tryApiGeneration(userQuery);

                // If API fails, use mock content
                if (!success) {
                    console.log("API generation failed, using fallback mock content");
                    await mockContentGeneration(userQuery);
                }
            } catch (error) {
                console.error('Final error in content generation:', error);
                generatedTitle.textContent = 'Content Generation Error';
                generatedContent.innerHTML = `
            <p>We couldn't generate content at this time. Our system is currently using backup content.</p>
            <div class="sample-content">
                <h4>Sample Content for: ${userQuery}</h4>
                <p>This is where you would see AI-generated content about ${userQuery}. 
                Our system currently can't connect to the AI service, but you can still explore 
                the platform's features.</p>
            </div>
        `;
            } finally {
                // Hide loading indicator
                loadingIndicator.classList.add('hidden');
            }
        }

        // Try generating content with the API
        async function tryApiGeneration(query) {
            try {
                // Enhanced prompt for better results
                const prompt = `Write a concise, informative article about "${query}" that would be useful for marketing purposes. 
        Include a compelling title on the first line, followed by approximately 250 words of content in 3-4 paragraphs.
        Focus on providing valuable information while incorporating relevant keywords for SEO.`;

                const requestBody = {
                    contents: [{
                        parts: [{
                            text: prompt
                        }]
                    }]
                };

                console.log("Calling Gemini API with URL:", GEMINI_API_URL);

                const response = await fetch(`${GEMINI_API_URL}?key=${GEMINI_API_KEY}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(requestBody)
                });

                console.log("API response status:", response.status);

                if (!response.ok) {
                    throw new Error(`API request failed with status ${response.status}`);
                }

                const responseData = await response.json();

                if (!responseData.candidates || responseData.candidates.length === 0 ||
                    !responseData.candidates[0].content || !responseData.candidates[0].content.parts) {
                    throw new Error("Invalid response structure from API");
                }

                const textResponse = responseData.candidates[0].content.parts[0].text;
                processAndFormatContent(textResponse, query);
                return true;
            } catch (error) {
                console.error("Error calling Gemini API:", error);
                return false;
            }
        }

        // Improved content processing with better title and content extraction
        function processAndFormatContent(textResponse, query) {
            if (!textResponse || textResponse.trim() === '') {
                throw new Error("Empty response received");
            }

            // Split content by lines to separate title from body
            const lines = textResponse.split('\n').map(line => line.trim()).filter(line => line !== '');

            // Extract title (first non-empty line)
            let title = lines[0];

            // Clean up title - remove markdown formatting and quotes
            title = title.replace(/^#+ /, '')  // Remove markdown headings
                .replace(/^["']|["']$/g, '')  // Remove quotes
                .replace(/^\*\*|\*\*$/g, ''); // Remove bold markers

            // If title is missing or seems too long to be a title (>100 chars), generate a new one
            if (!title || title.length > 100) {
                title = `The Complete Guide to ${query.charAt(0).toUpperCase() + query.slice(1)}`;
            }

            // Extract content (everything after the title)
            let content = lines.slice(1).join('\n\n');

            // If content is too short, use backup content generation
            if (content.split(' ').length < 150) {
                throw new Error("Generated content is too short");
            }

            // Display the processed content
            displayGeneratedContent(title, content);
        }

        // Mock content generation for fallback
        async function mockContentGeneration(query) {
            // Simulate API delay
            await new Promise(resolve => setTimeout(resolve, 1500));

            // Create mock content based on the query
            const mockContent = generateMockContent(query);

            // Display the mock content
            displayGeneratedContent(mockContent.title, mockContent.content);
        }

        // Enhanced mock content generation for more realistic fallback
        function generateMockContent(query) {
            // Capitalize first letter of each word in query for the title
            const formattedQuery = query.split(' ')
                .map(word => word.charAt(0).toUpperCase() + word.slice(1).toLowerCase())
                .join(' ');

            // More diverse title templates for better variety
            const titles = [
                `The Ultimate Guide to ${formattedQuery}`,
                `Why ${formattedQuery} Matters in ${new Date().getFullYear()}`,
                `How ${formattedQuery} Is Transforming Industries Today`,
                `${formattedQuery}: Everything You Need to Know`,
                `The Benefits of ${formattedQuery} for Your Business`,
                `Mastering ${formattedQuery}: Expert Tips and Strategies`,
                `${formattedQuery} 101: A Beginner's Guide`,
                `The Future of ${formattedQuery}: Trends and Predictions`
            ];

            const title = titles[Math.floor(Math.random() * titles.length)];

            // Generate 3-4 paragraphs that together are around 250 words
            const paragraphTemplates = [
                // Intro paragraph
                `${formattedQuery} has become a crucial element in today's fast-paced business environment. Organizations of all sizes are discovering the competitive advantages that effective implementation of ${query} can provide. As technology continues to evolve, understanding and leveraging ${query} becomes increasingly important for staying relevant in the market.`,

                // Benefits paragraph
                `The benefits of adopting ${query} are numerous and significant. First, it can dramatically improve operational efficiency by streamlining workflows and reducing redundancies. Second, it enables better decision-making through enhanced data collection and analysis capabilities. Finally, it creates opportunities for innovation that might otherwise be overlooked in traditional approaches.`,

                // Implementation paragraph
                `When implementing ${query} strategies, it's essential to begin with a clear assessment of your current situation and specific goals. Creating a step-by-step roadmap with measurable milestones will ensure consistent progress. Additionally, investing in proper training and resources will maximize the return on your ${query} investment while minimizing potential disruptions to your operations.`,

                // Future outlook paragraph
                `Looking ahead, experts predict that ${formattedQuery} will continue to evolve rapidly in response to changing market demands. Organizations that successfully integrate ${query} into their core business practices will be better positioned to adapt to future challenges and opportunities. By staying informed about emerging trends and best practices in ${query}, you can maintain a competitive edge in your industry.`,

                // Technical aspects
                `From a technical perspective, ${formattedQuery} incorporates several key components that work together synergistically. The underlying infrastructure must be robust enough to support ongoing development while remaining flexible enough to adapt to new requirements. Modern ${query} solutions typically feature modular architectures that facilitate scalability and integration with existing systems.`,

                // Case study reference
                `Case studies have demonstrated the real-world impact of ${formattedQuery} across various sectors. For instance, companies that have implemented comprehensive ${query} strategies have reported significant improvements in customer satisfaction and retention rates. These successes provide valuable blueprints for organizations looking to achieve similar results with their own ${query} initiatives.`
            ];

            // Shuffle paragraphs and select 3-4 to get approximately 250 words
            const shuffledParagraphs = [...paragraphTemplates].sort(() => 0.5 - Math.random());
            let totalWords = 0;
            const selectedParagraphs = [];

            for (const paragraph of shuffledParagraphs) {
                const wordCount = paragraph.split(' ').length;
                if (totalWords + wordCount <= 280) { // Aim for slightly over 250 to be safe
                    selectedParagraphs.push(paragraph);
                    totalWords += wordCount;

                    // Once we have at least 3 paragraphs and are near 250 words, stop
                    if (selectedParagraphs.length >= 3 && totalWords >= 240) {
                        break;
                    }
                }
            }

            return {
                title: title,
                content: selectedParagraphs.join('\n\n')
            };
        }

        // Display the generated content
        function displayGeneratedContent(title, content) {
            generatedTitle.textContent = title;

            // Format the content with paragraphs - handle different paragraph separators
            let paragraphs = [];

            // Try different paragraph separators
            if (content.includes('\n\n')) {
                paragraphs = content.split('\n\n');
            } else if (content.includes('\n')) {
                paragraphs = content.split('\n').filter(p => p.trim() !== '');
            } else {
                paragraphs = [content];
            }

            const formattedContent = paragraphs.map(p => `<p>${p.trim()}</p>`).join('');

            generatedContent.innerHTML = formattedContent;

            // Add animation effect
            generatedContent.style.opacity = '0';
            setTimeout(() => {
                generatedContent.style.transition = 'opacity 0.5s ease';
                generatedContent.style.opacity = '1';
            }, 50);
        }

        // Sample blog posts data (in a real app, this would come from an API)
        const blogPostsData = [
            {
                id: 1,
                title: 'Leveraging AI for Content Strategy',
                excerpt: 'Learn how AI tools can transform your content strategy and boost engagement.',
                category: 'marketing',
                image: 'https://images.unsplash.com/photo-1620712943543-bcc4688e7485?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                date: '2023-10-15'
            },
            {
                id: 2,
                title: 'Converting Content to Sales: A Guide',
                excerpt: 'Discover proven strategies to turn your content into a sales-generating machine.',
                category: 'sales',
                image: 'https://images.unsplash.com/photo-1553877522-43269d4ea984?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                date: '2023-10-12'
            },
            {
                id: 3,
                title: 'Building Your Brand Through Content',
                excerpt: 'How consistent, quality content helps establish and strengthen your brand profile.',
                category: 'profile',
                image: 'https://images.unsplash.com/photo-1493612276216-ee3925520721?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                date: '2023-10-08'
            },
            {
                id: 4,
                title: 'SEO Optimization Techniques for 2023',
                excerpt: 'Stay ahead of the curve with these cutting-edge SEO strategies for content creators.',
                category: 'marketing',
                image: 'https://images.unsplash.com/photo-1432888498266-38ffec3eaf0a?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                date: '2023-10-05'
            },
            {
                id: 5,
                title: 'Sales Copywriting That Converts',
                excerpt: 'Master the art of persuasive copywriting to boost your conversion rates immediately.',
                category: 'sales',
                image: 'https://images.unsplash.com/photo-1556155092-490a1ba16284?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                date: '2023-10-01'
            },
            {
                id: 6,
                title: 'Personal Branding for Entrepreneurs',
                excerpt: 'Why your personal brand matters and how to develop it alongside your business.',
                category: 'profile',
                image: 'https://images.unsplash.com/photo-1507679799987-c73779587ccf?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                date: '2023-09-28'
            }
        ];

        // Load blog posts based on selected category
        function loadBlogPosts(category) {
            // Clear the blog container
            blogContainer.innerHTML = '';

            // Filter posts by category if not 'all'
            const filteredPosts = category === 'all'
                ? blogPostsData
                : blogPostsData.filter(post => post.category === category);

            // If no posts in the category
            if (filteredPosts.length === 0) {
                blogContainer.innerHTML = '<p class="no-posts">No posts found in this category.</p>';
                return;
            }

            // Create and append blog post elements
            filteredPosts.forEach(post => {
                const postElement = createBlogPostElement(post);
                blogContainer.appendChild(postElement);
            });

            // Add fade-in animation
            const posts = blogContainer.querySelectorAll('.blog-post');
            posts.forEach((post, index) => {
                post.style.opacity = '0';
                setTimeout(() => {
                    post.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                    post.style.opacity = '1';
                }, index * 100);
            });
        }

        // Create a blog post element
        function createBlogPostElement(post) {
            const postElement = document.createElement('div');
            postElement.classList.add('blog-post');

            // Category label based on the post's category
            let categoryLabel = '';
            switch (post.category) {
                case 'marketing':
                    categoryLabel = 'Marketing';
                    break;
                case 'sales':
                    categoryLabel = 'Sales';
                    break;
                case 'profile':
                    categoryLabel = 'Profile';
                    break;
                default:
                    categoryLabel = 'General';
            }

            postElement.innerHTML = `
        <img src="${post.image}" alt="${post.title}" class="blog-image">
        <div class="blog-content">
            <span class="blog-category">${categoryLabel}</span>
            <h3>${post.title}</h3>
            <p>${post.excerpt}</p>
            <div class="blog-date">
                <i class="far fa-calendar-alt"></i>
                ${formatDate(post.date)}
            </div>
        </div>
    `;

            return postElement;
        }

        // Format date to readable format
        function formatDate(dateString) {
            const options = { year: 'numeric', month: 'long', day: 'numeric' };
            return new Date(dateString).toLocaleDateString('en-US', options);
        }

        // Handle proposal form submission
        function handleProposalSubmit(e) {
            e.preventDefault();

            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            const businessType = document.getElementById('business-type').value;
            const contentNeeds = document.getElementById('content-needs').value;

            // Validate form inputs
            if (!name || !email || !contentNeeds) {
                showFormMessage('Please fill in all required fields', 'error');
                return;
            }

            // In a real application, you would send this data to your backend
            // For demo purposes, we'll just show a success message
            console.log('Form submitted:', { name, email, businessType, contentNeeds });

            // Show success message and reset form
            showFormMessage('Your proposal request has been submitted successfully!', 'success');
            proposalForm.reset();
        }

        // Show form submission message
        function showFormMessage(message, type) {
            // Remove any existing message
            const existingMessage = document.querySelector('.form-message');
            if (existingMessage) {
                existingMessage.remove();
            }

            // Create new message element
            const messageElement = document.createElement('div');
            messageElement.classList.add('form-message', type === 'error' ? 'form-error' : 'form-success');
            messageElement.textContent = message;

            // Insert before the form
            proposalForm.parentNode.insertBefore(messageElement, proposalForm);

            // Automatically remove after 5 seconds
            setTimeout(() => {
                messageElement.remove();
            }, 5000);
        }

        // Add these CSS styles to styles.css for form messages
        document.head.insertAdjacentHTML('beforeend', `
<style>
.form-message {
    padding: 1rem;
    margin-bottom: 1.5rem;
    border-radius: 8px;
    text-align: center;
}
.form-success {
    background-color: rgba(16, 185, 129, 0.1);
    border: 1px solid rgba(16, 185, 129, 0.2);
    color: #10B981;
}
.form-error {
    background-color: rgba(239, 68, 68, 0.1);
    border: 1px solid rgba(239, 68, 68, 0.2);
    color: #EF4444;
}
.error-details {
    color: #EF4444;
    font-size: 0.9rem;
    margin: 1rem 0;
}
.retry-button {
    background: linear-gradient(90deg, #2A5CAA, #3D8DF5);
    color: #FFFFFF;
    border: none;
    padding: 0.75rem 1.5rem;
    border-radius: 50px;
    font-weight: 600;
    cursor: pointer;
    margin-top: 1rem;
    transition: all var(--transition-speed) ease;
}

.retry-button:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(42, 92, 170, 0.3);
}
</style>
`);

        // Add styling for sample content display
        document.head.insertAdjacentHTML('beforeend', `
<style>
.sample-content {
    background-color: rgba(255, 255, 255, 0.05);
    border-radius: 8px;
    padding: 1.5rem;
    margin-top: 1.5rem;
    border: 1px solid rgba(56, 189, 248, 0.2);
}

.sample-content h4 {
    color: #38BDF8;
    margin-bottom: 1rem;
}
</style>
`);

        // Initialize content planner
        function initContentPlanner() {
            // Set up event listeners
            if (prevMonthBtn && nextMonthBtn) {
                prevMonthBtn.addEventListener('click', () => navigateMonth(-1));
                nextMonthBtn.addEventListener('click', () => navigateMonth(1));

                viewButtons.forEach(button => {
                    button.addEventListener('click', () => {
                        viewButtons.forEach(btn => btn.classList.remove('active'));
                        button.classList.add('active');
                        currentView = button.getAttribute('data-view');
                        renderCalendar();
                    });
                });

                closeModalBtn.addEventListener('click', () => {
                    planningModal.classList.add('hidden');
                });

                scheduleForm.addEventListener('submit', handleScheduleSubmit);

                generateIdeasBtn.addEventListener('click', generateContentIdeas);

                // Close modal when clicking outside
                window.addEventListener('click', (e) => {
                    if (e.target === planningModal) {
                        planningModal.classList.add('hidden');
                    }
                });

                // Initial render
                renderCalendar();
                renderScheduledContent();
            }
        }

        // Navigate between months
        function navigateMonth(direction) {
            currentDate = new Date(currentDate.getFullYear(), currentDate.getMonth() + direction, 1);
            renderCalendar();
        }

        // Render the calendar based on current view
        function renderCalendar() {
            const month = currentDate.getMonth();
            const year = currentDate.getFullYear();

            // Update the month/year display
            currentMonthDisplay.textContent = `${new Date(year, month, 1).toLocaleString('default', { month: 'long' })} ${year}`;

            // Clear the calendar grid
            calendarGrid.innerHTML = '';

            if (currentView === 'month') {
                renderMonthView(month, year);
            } else if (currentView === 'week') {
                renderWeekView();
            } else {
                renderListView();
            }
        }

        // Render month view of the calendar
        function renderMonthView(month, year) {
            const firstDay = new Date(year, month, 1).getDay();
            const daysInMonth = new Date(year, month + 1, 0).getDate();
            const today = new Date();

            // Previous month days
            const prevMonthDays = new Date(year, month, 0).getDate();
            for (let i = firstDay - 1; i >= 0; i--) {
                const dayElement = createDayElement(prevMonthDays - i, true);
                calendarGrid.appendChild(dayElement);
            }

            // Current month days
            for (let day = 1; day <= daysInMonth; day++) {
                const date = new Date(year, month, day);
                const isToday = date.getDate() === today.getDate() &&
                    date.getMonth() === today.getMonth() &&
                    date.getFullYear() === today.getFullYear();

                const dayElement = createDayElement(day, false, isToday, date);
                calendarGrid.appendChild(dayElement);
            }

            // Fill remaining grid with next month's days
            const totalCells = 42; // 6 rows × 7 days
            const remainingCells = totalCells - (firstDay + daysInMonth);
            for (let i = 1; i <= remainingCells; i++) {
                const dayElement = createDayElement(i, true);
                calendarGrid.appendChild(dayElement);
            }
        }

        // Create a day element for the calendar
        function createDayElement(day, isOtherMonth, isToday = false, date = null) {
            const dayElement = document.createElement('div');
            dayElement.classList.add('calendar-day');

            if (isOtherMonth) {
                dayElement.classList.add('other-month');
            }

            if (isToday) {
                dayElement.classList.add('today');
            }

            const dayHeader = document.createElement('div');
            dayHeader.classList.add('day-header');

            const dayNumber = document.createElement('span');
            dayNumber.classList.add('day-number');
            dayNumber.textContent = day;

            const addButton = document.createElement('button');
            addButton.classList.add('add-content');
            addButton.innerHTML = '<i class="fas fa-plus"></i>';

            // Only add event listener for current month days
            if (!isOtherMonth && date) {
                addButton.addEventListener('click', () => openPlanningModal(date));
            }

            dayHeader.appendChild(dayNumber);
            dayHeader.appendChild(addButton);

            const dayContent = document.createElement('div');
            dayContent.classList.add('day-content');

            // Add scheduled content for this day
            if (date) {
                const dateString = date.toISOString().split('T')[0];
                const dayContents = getContentForDate(dateString);

                if (dayContents.length > 0) {
                    dayContents.slice(0, 3).forEach(item => {
                        const contentItem = document.createElement('div');
                        contentItem.classList.add('content-item', `content-type-${item.type}`);
                        contentItem.textContent = item.title;
                        contentItem.addEventListener('click', () => openEditModal(item));
                        dayContent.appendChild(contentItem);
                    });

                    if (dayContents.length > 3) {
                        const moreIndicator = document.createElement('div');
                        moreIndicator.classList.add('more-indicator');
                        moreIndicator.textContent = `+${dayContents.length - 3} more`;
                        dayContent.appendChild(moreIndicator);
                    }
                }
            }

            dayElement.appendChild(dayHeader);
            dayElement.appendChild(dayContent);

            return dayElement;
        }

        // Get content scheduled for a specific date
        function getContentForDate(dateString) {
            return contentPlan.filter(item => item.date === dateString);
        }

        // Open the planning modal for a specific date
        function openPlanningModal(date = null) {
            const contentDateInput = document.getElementById('content-date');

            if (date) {
                contentDateInput.value = date.toISOString().split('T')[0];
            } else {
                contentDateInput.value = new Date().toISOString().split('T')[0];
            }

            // Clear form
            document.getElementById('content-title').value = '';
            document.getElementById('content-type').value = 'blog';
            document.getElementById('content-description').value = '';

            // Show modal
            planningModal.classList.remove('hidden');
        }

        // Open edit modal for existing content
        function openEditModal(item) {
            document.getElementById('content-title').value = item.title;
            document.getElementById('content-date').value = item.date;
            document.getElementById('content-type').value = item.type;
            document.getElementById('content-description').value = item.description;

            // Store the item ID to update instead of create new
            scheduleForm.dataset.itemId = item.id;

            planningModal.classList.remove('hidden');
        }

        // Handle form submission for scheduling content
        function handleScheduleSubmit(e) {
            e.preventDefault();

            const title = document.getElementById('content-title').value;
            const date = document.getElementById('content-date').value;
            const type = document.getElementById('content-type').value;
            const description = document.getElementById('content-description').value;

            const itemId = scheduleForm.dataset.itemId;

            if (itemId) {
                // Update existing item
                const index = contentPlan.findIndex(item => item.id === itemId);
                if (index !== -1) {
                    contentPlan[index] = {
                        ...contentPlan[index],
                        title,
                        date,
                        type,
                        description
                    };
                }
                delete scheduleForm.dataset.itemId;
            } else {
                // Add new item
                const newItem = {
                    id: Date.now().toString(),
                    title,
                    date,
                    type,
                    description,
                    created: new Date().toISOString()
                };

                contentPlan.push(newItem);
            }

            // Save to localStorage
            localStorage.setItem('contentPlan', JSON.stringify(contentPlan));

            // Update the UI
            renderCalendar();
            renderScheduledContent();

            // Close the modal
            planningModal.classList.add('hidden');
        }

        // Generate content ideas using the AI
        function generateContentIdeas() {
            const contentType = document.getElementById('content-type').value;
            const industryInput = document.getElementById('content-description');
            const industry = industryInput.value.trim() || 'general';

            // Show loading state
            generateIdeasBtn.disabled = true;
            generateIdeasBtn.textContent = 'Generating...';

            // Create idea suggestion UI
            const titleInput = document.getElementById('content-title');
            let suggestionContainer = document.querySelector('.idea-suggestions');

            if (!suggestionContainer) {
                suggestionContainer = document.createElement('div');
                suggestionContainer.classList.add('idea-suggestions');
                titleInput.parentNode.appendChild(suggestionContainer);
            }

            suggestionContainer.innerHTML = '<div class="suggestion-loader"><div class="spinner-small"></div> Generating ideas...</div>';

            // Try to use the Gemini API
            if (window.GeminiAPI && window.GeminiAPI.generateIdeas) {
                window.GeminiAPI.generateIdeas(contentType, industry)
                    .then(response => {
                        if (response.success) {
                            const ideas = window.GeminiAPI.parseIdeas(response.data);
                            displayContentIdeas(ideas, titleInput, suggestionContainer);
                        } else {
                            throw new Error("Failed to generate ideas");
                        }
                    })
                    .catch(error => {
                        console.error('Error generating ideas:', error);
                        fallbackToMockIdeas(contentType, titleInput, suggestionContainer);
                    })
                    .finally(() => {
                        generateIdeasBtn.disabled = false;
                        generateIdeasBtn.textContent = 'Generate Ideas';
                    });
            } else {
                // Use mock generation if API not available
                fallbackToMockIdeas(contentType, titleInput, suggestionContainer);
                generateIdeasBtn.disabled = false;
                generateIdeasBtn.textContent = 'Generate Ideas';
            }
        }

        // Display AI-generated content ideas
        function displayContentIdeas(ideas, titleInput, container) {
            if (!ideas || ideas.length === 0) {
                container.innerHTML = '<p class="no-suggestions">No ideas generated. Try again or enter your own title.</p>';
                return;
            }

            const suggestionsList = document.createElement('div');
            suggestionsList.classList.add('suggestions-list');

            // Add title for suggestions
            const suggestionsTitle = document.createElement('h4');
            suggestionsTitle.textContent = 'Choose a suggestion:';
            suggestionsList.appendChild(suggestionsTitle);

            // Add each idea as a clickable suggestion
            ideas.forEach((idea, index) => {
                const suggestion = document.createElement('div');
                suggestion.classList.add('suggestion-item');
                suggestion.textContent = idea;

                suggestion.addEventListener('click', () => {
                    titleInput.value = idea;
                    // Highlight the selected suggestion
                    document.querySelectorAll('.suggestion-item').forEach(item => {
                        item.classList.remove('selected');
                    });
                    suggestion.classList.add('selected');
                });

                suggestionsList.appendChild(suggestion);
            });

            // Clear container and add new suggestions
            container.innerHTML = '';
            container.appendChild(suggestionsList);

            // Auto-select the first suggestion
            if (ideas.length > 0) {
                titleInput.value = ideas[0];
                suggestionsList.querySelector('.suggestion-item').classList.add('selected');
            }
        }

        // Fallback to mock ideas
        function fallbackToMockIdeas(contentType, titleInput, container) {
            const mockIdeas = getMockIdeasByType(contentType);
            displayContentIdeas(mockIdeas, titleInput, container);
        }

        // Get mock ideas based on content type
        function getMockIdeasByType(contentType) {
            const mockIdeasByType = {
                blog: [
                    "10 Proven Strategies to Increase Your Conversion Rate in 2023",
                    "The Ultimate Guide to Content Marketing for Small Businesses",
                    "How AI is Revolutionizing Content Creation: A Deep Dive",
                    "5 Content Marketing Mistakes You're Making (And How to Fix Them)",
                    "Content ROI: Measuring the Success of Your Content Strategy"
                ],
                social: [
                    "Behind the Scenes: A Day in the Life at [Company Name]",
                    "Industry Myth Busters: Is [Common Belief] Really True?",
                    "Meet the Team: Spotlight on Our [Department] Heroes",
                    "Tuesday Tip: One Simple Hack to Improve Your [Industry Task]",
                    "We're Celebrating: [Achievement] Milestone Reached!"
                ],
                email: [
                    "Your [Month] Industry Insights Have Arrived",
                    "Don't Miss Out: Exclusive Opportunity Inside",
                    "[First Name], We've Prepared Something Special for You",
                    "The 5 [Industry] Trends You Can't Ignore This Quarter",
                    "Quick Question About Your [Product/Service] Goals"
                ],
                video: [
                    "Ultimate Tutorial: Mastering [Industry Skill] in Under 10 Minutes",
                    "[Product] Features Showcase: What's New in 2023",
                    "Expert Interview: The Future of [Industry] with [Expert Name]",
                    "Customer Success Story: How [Company] Achieved [Result]",
                    "Quick Tips: 5 Ways to Improve Your [Industry Process]"
                ]
            };

            return mockIdeasByType[contentType] || mockIdeasByType.blog;
        }

        // Add idea suggestion styles
        document.head.insertAdjacentHTML('beforeend', `
<style>
.idea-suggestions {
    margin-top: 1rem;
    border-radius: 8px;
    background-color: rgba(255, 255, 255, 0.03);
    overflow: hidden;
}

.suggestion-loader {
    padding: 1rem;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    color: #94A3B8;
}

.spinner-small {
    width: 20px;
    height: 20px;
    border: 3px solid rgba(255, 255, 255, 0.1);
    border-top-color: #38BDF8;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

.suggestions-list h4 {
    padding: 0.75rem 1rem;
    margin: 0;
    font-size: 0.9rem;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    color: #38BDF8;
}

.suggestion-item {
    padding: 0.75rem 1rem;
    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    cursor: pointer;
    transition: all var(--transition-speed) ease;
    font-size: 0.9rem;
}

.suggestion-item:last-child {
    border-bottom: none;
}

.suggestion-item:hover {
    background-color: rgba(255, 255, 255, 0.05);
}

.suggestion-item.selected {
    background-color: rgba(56, 189, 248, 0.1);
    color: #38BDF8;
}

.no-suggestions {
    padding: 1rem;
    color: #94A3B8;
    text-align: center;
}
</style>
`);

        // Render the scheduled content list
        function renderScheduledContent() {
            scheduledContentContainer.innerHTML = '';

            // Sort by date (ascending)
            const sortedContent = [...contentPlan].sort((a, b) => new Date(a.date) - new Date(b.date));

            // Get only upcoming content (today and later)
            const today = new Date();
            today.setHours(0, 0, 0, 0);

            const upcomingContent = sortedContent.filter(item => {
                const itemDate = new Date(item.date);
                return itemDate >= today;
            });

            if (upcomingContent.length === 0) {
                const emptyMessage = document.createElement('p');
                emptyMessage.textContent = 'No upcoming content scheduled. Use the calendar to plan your content.';
                emptyMessage.classList.add('empty-message');
                scheduledContentContainer.appendChild(emptyMessage);
                return;
            }

            // Display the next 5 upcoming items
            upcomingContent.slice(0, 5).forEach(item => {
                const itemElement = createScheduledItemElement(item);
                scheduledContentContainer.appendChild(itemElement);
            });
        }

        // Create a scheduled item element
        function createScheduledItemElement(item) {
            const itemElement = document.createElement('div');
            itemElement.classList.add('scheduled-item');

            const infoElement = document.createElement('div');
            infoElement.classList.add('scheduled-info');

            const titleElement = document.createElement('div');
            titleElement.classList.add('scheduled-title');
            titleElement.textContent = item.title;

            const metaElement = document.createElement('div');
            metaElement.classList.add('scheduled-meta');

            const dateElement = document.createElement('span');
            dateElement.innerHTML = `<i class="far fa-calendar"></i> ${formatScheduleDate(item.date)}`;

            const typeElement = document.createElement('span');
            typeElement.innerHTML = `<i class="fas fa-tag"></i> ${capitalizeFirstLetter(item.type)}`;

            metaElement.appendChild(dateElement);
            metaElement.appendChild(typeElement);

            infoElement.appendChild(titleElement);
            infoElement.appendChild(metaElement);

            const actionsElement = document.createElement('div');
            actionsElement.classList.add('scheduled-actions');

            const editButton = document.createElement('button');
            editButton.classList.add('action-button', 'edit-button');
            editButton.innerHTML = '<i class="fas fa-edit"></i>';
            editButton.addEventListener('click', () => openEditModal(item));

            const deleteButton = document.createElement('button');
            deleteButton.classList.add('action-button', 'delete-button');
            deleteButton.innerHTML = '<i class="fas fa-trash-alt"></i>';
            deleteButton.addEventListener('click', () => deleteContentItem(item.id));

            actionsElement.appendChild(editButton);
            actionsElement.appendChild(deleteButton);

            itemElement.appendChild(infoElement);
            itemElement.appendChild(actionsElement);

            return itemElement;
        }

        // Format date for display
        function formatScheduleDate(dateString) {
            const date = new Date(dateString);
            return date.toLocaleDateString('en-US', { weekday: 'short', month: 'short', day: 'numeric' });
        }

        // Capitalize first letter of a string
        function capitalizeFirstLetter(string) {
            return string.charAt(0).toUpperCase() + string.slice(1);
        }

        // Delete a content item
        function deleteContentItem(id) {
            if (confirm('Are you sure you want to delete this content item?')) {
                contentPlan = contentPlan.filter(item => item.id !== id);
                localStorage.setItem('contentPlan', JSON.stringify(contentPlan));

                renderCalendar();
                renderScheduledContent();
            }
        }

        // Week view implementation - replacing the broken implementation
        function renderWeekView() {
            const weekStart = new Date(currentDate);

            // Adjust to start the week on Sunday
            const day = weekStart.getDay();
            weekStart.setDate(weekStart.getDate() - day);

            // Create week header
            const weekHeader = document.createElement('div');
            weekHeader.classList.add('week-header');
            weekHeader.innerHTML = `
        <h4>Week of ${weekStart.toLocaleDateString('en-US', { month: 'short', day: 'numeric' })} - 
        ${new Date(weekStart.getTime() + 6 * 24 * 60 * 60 * 1000).toLocaleDateString('en-US', { month: 'short', day: 'numeric' })}</h4>
    `;
            calendarGrid.appendChild(weekHeader);

            // Create days of the week
            for (let i = 0; i < 7; i++) {
                const date = new Date(weekStart);
                date.setDate(date.getDate() + i);

                const dayContainer = document.createElement('div');
                dayContainer.classList.add('week-day-container');

                // Check if it's today
                const isToday = date.toDateString() === new Date().toDateString();
                if (isToday) {
                    dayContainer.classList.add('today');
                }

                // Day header
                const dayHeader = document.createElement('div');
                dayHeader.classList.add('week-day-header');

                const dayName = document.createElement('div');
                dayName.classList.add('week-day-name');
                dayName.textContent = date.toLocaleDateString('en-US', { weekday: 'short' });

                const dayDate = document.createElement('div');
                dayDate.classList.add('week-day-date');
                dayDate.textContent = date.getDate();

                const addButton = document.createElement('button');
                addButton.classList.add('add-content', 'week-add-btn');
                addButton.innerHTML = '<i class="fas fa-plus"></i>';
                addButton.addEventListener('click', () => openPlanningModal(date));

                dayHeader.appendChild(dayName);
                dayHeader.appendChild(dayDate);
                dayHeader.appendChild(addButton);

                // Day content (scheduled items)
                const dayContent = document.createElement('div');
                dayContent.classList.add('week-day-content');

                // Get content for this day
                const dateString = date.toISOString().split('T')[0];
                const dayItems = getContentForDate(dateString);

                if (dayItems.length > 0) {
                    dayItems.forEach(item => {
                        const itemElement = createWeekViewItem(item);
                        dayContent.appendChild(itemElement);
                    });
                } else {
                    const emptyIndicator = document.createElement('div');
                    emptyIndicator.classList.add('empty-day-indicator');
                    emptyIndicator.textContent = 'No content scheduled';
                    dayContent.appendChild(emptyIndicator);
                }

                dayContainer.appendChild(dayHeader);
                dayContainer.appendChild(dayContent);
                calendarGrid.appendChild(dayContainer);
            }
        }

        // Create a week view content item
        function createWeekViewItem(item) {
            const itemElement = document.createElement('div');
            itemElement.classList.add('week-content-item', `content-type-${item.type}`);

            // Add time if available (future enhancement)
            const timeString = item.time ? `${item.time} • ` : '';

            itemElement.innerHTML = `
        <div class="week-item-title">${item.title}</div>
        <div class="week-item-meta">${timeString}${capitalizeFirstLetter(item.type)}</div>
    `;

            itemElement.addEventListener('click', () => openEditModal(item));

            return itemElement;
        }

        // List view implementation - replacing the broken implementation
        function renderListView() {
            // Create month selector for list view
            const monthSelector = document.createElement('div');
            monthSelector.classList.add('list-month-selector');

            const currentMonthName = currentDate.toLocaleString('default', { month: 'long', year: 'numeric' });

            monthSelector.innerHTML = `
        <h4>Content Schedule: ${currentMonthName}</h4>
        <div class="list-filters">
            <select id="list-filter-type">
                <option value="all">All Types</option>
                <option value="blog">Blog Posts</option>
                <option value="social">Social Media</option>
                <option value="email">Emails</option>
                <option value="video">Videos</option>
            </select>
            <button id="list-today-btn" class="list-today-button">Today</button>
        </div>
    `;

            calendarGrid.appendChild(monthSelector);

            // Add event listeners to filters
            setTimeout(() => {
                const typeFilter = document.getElementById('list-filter-type');
                if (typeFilter) {
                    typeFilter.addEventListener('change', () => {
                        renderListContent(typeFilter.value);
                    });
                }

                const todayBtn = document.getElementById('list-today-btn');
                if (todayBtn) {
                    todayBtn.addEventListener('click', () => {
                        scrollToTodayInList();
                    });
                }
            }, 0);

            // Create list container
            const listContainer = document.createElement('div');
            listContainer.classList.add('list-container');
            listContainer.id = 'list-content-container';
            calendarGrid.appendChild(listContainer);

            // Render the list content (default: all types)
            renderListContent('all');
        }

        // Render the list content based on filter
        function renderListContent(typeFilter) {
            const listContainer = document.getElementById('list-content-container');
            if (!listContainer) return;

            // Clear the container
            listContainer.innerHTML = '';

            // Get the first and last day of the month
            const year = currentDate.getFullYear();
            const month = currentDate.getMonth();
            const firstDay = new Date(year, month, 1);
            const lastDay = new Date(year, month + 1, 0);

            // Get all content items for the current month
            const monthContent = contentPlan.filter(item => {
                const itemDate = new Date(item.date);
                return itemDate >= firstDay && itemDate <= lastDay &&
                    (typeFilter === 'all' || item.type === typeFilter);
            });

            // Sort by date
            monthContent.sort((a, b) => new Date(a.date) - new Date(b.date));

            // Group by date
            const groupedByDate = {};
            monthContent.forEach(item => {
                if (!groupedByDate[item.date]) {
                    groupedByDate[item.date] = [];
                }
                groupedByDate[item.date].push(item);
            });

            // No content message if empty
            if (Object.keys(groupedByDate).length === 0) {
                const emptyMessage = document.createElement('div');
                emptyMessage.classList.add('list-empty-message');
                emptyMessage.innerHTML = `
            <p>No content scheduled for ${currentDate.toLocaleString('default', { month: 'long' })} 
               ${typeFilter !== 'all' ? `(${capitalizeFirstLetter(typeFilter)} content)` : ''}</p>
            <button id="add-new-content-btn" class="add-new-content-button">
                <i class="fas fa-plus"></i> Schedule New Content
            </button>
        `;
                listContainer.appendChild(emptyMessage);

                // Add event listener
                setTimeout(() => {
                    const addBtn = document.getElementById('add-new-content-btn');
                    if (addBtn) {
                        addBtn.addEventListener('click', () => openPlanningModal());
                    }
                }, 0);

                return;
            }

            // Create list items for each date
            const today = new Date();
            today.setHours(0, 0, 0, 0);

            Object.keys(groupedByDate).forEach(dateString => {
                const date = new Date(dateString);
                const items = groupedByDate[dateString];

                // Create date header
                const dateHeader = document.createElement('div');
                dateHeader.classList.add('list-date-header');

                // Check if this date is today
                const isToday = date.toDateString() === today.toDateString();
                if (isToday) {
                    dateHeader.classList.add('today');
                    dateHeader.id = 'today-in-list';
                }

                // Format date: "Monday, June 15"
                const formattedDate = date.toLocaleDateString('en-US', {
                    weekday: 'long',
                    month: 'long',
                    day: 'numeric'
                });

                dateHeader.innerHTML = `
            <div class="list-date">${formattedDate}</div>
            <button class="list-add-btn" data-date="${dateString}">
                <i class="fas fa-plus"></i> Add
            </button>
        `;

                listContainer.appendChild(dateHeader);

                // Create container for this date's items
                const dateItemsContainer = document.createElement('div');
                dateItemsContainer.classList.add('list-date-items');

                // Add each content item
                items.forEach(item => {
                    const itemElement = createListContentItem(item);
                    dateItemsContainer.appendChild(itemElement);
                });

                listContainer.appendChild(dateItemsContainer);
            });

            // Add event listeners to add buttons
            document.querySelectorAll('.list-add-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    const dateString = btn.getAttribute('data-date');
                    openPlanningModal(new Date(dateString));
                });
            });
        }

        // Create a list content item
        function createListContentItem(item) {
            const itemElement = document.createElement('div');
            itemElement.classList.add('list-content-item');

            // Get icon based on content type
            let typeIcon = '';
            switch (item.type) {
                case 'blog':
                    typeIcon = '<i class="fas fa-file-alt"></i>';
                    break;
                case 'social':
                    typeIcon = '<i class="fas fa-share-alt"></i>';
                    break;
                case 'email':
                    typeIcon = '<i class="fas fa-envelope"></i>';
                    break;
                case 'video':
                    typeIcon = '<i class="fas fa-video"></i>';
                    break;
                default:
                    typeIcon = '<i class="fas fa-file"></i>';
            }

            itemElement.innerHTML = `
        <div class="list-item-icon ${item.type}-icon">${typeIcon}</div>
        <div class="list-item-details">
            <div class="list-item-title">${item.title}</div>
            <div class="list-item-description">${item.description || 'No description'}</div>
        </div>
        <div class="list-item-actions">
            <button class="list-edit-btn" title="Edit"><i class="fas fa-edit"></i></button>
            <button class="list-delete-btn" title="Delete"><i class="fas fa-trash-alt"></i></button>
        </div>
    `;

            // Add event listeners
            const editBtn = itemElement.querySelector('.list-edit-btn');
            const deleteBtn = itemElement.querySelector('.list-delete-btn');

            editBtn.addEventListener('click', () => openEditModal(item));
            deleteBtn.addEventListener('click', () => {
                if (confirm('Are you sure you want to delete this content item?')) {
                    deleteContentItem(item.id);
                }
            });

            return itemElement;
        }

        // Scroll to today in list view
        function scrollToTodayInList() {
            const todayElement = document.getElementById('today-in-list');
            if (todayElement) {
                todayElement.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        }

        // Content template functionality
        function initializeContentTemplates() {
            // Add template button to form
            const contentTypeSelect = document.getElementById('content-type');
            const contentTitleInput = document.getElementById('content-title');
            const contentDescriptionInput = document.getElementById('content-description');

            if (!contentTypeSelect || !contentTitleInput || !contentDescriptionInput) return;

            // Check if template button already exists
            if (document.querySelector('.template-button')) return;

            // Create template button
            const templateBtn = document.createElement('button');
            templateBtn.type = 'button';
            templateBtn.classList.add('template-button');
            templateBtn.innerHTML = '<i class="fas fa-file-alt"></i> Use Template';

            // Insert after content type select
            contentTypeSelect.parentNode.appendChild(templateBtn);

            // Template button event
            templateBtn.addEventListener('click', () => {
                const contentType = contentTypeSelect.value;
                applyContentTemplate(contentType, contentTitleInput, contentDescriptionInput);
            });
        }

        // Apply a template based on content type
        function applyContentTemplate(contentType, titleInput, descriptionInput) {
            const templates = {
                blog: {
                    title: "The Ultimate Guide to [Topic]",
                    description: "A comprehensive blog post covering the essentials of [Topic], including:\n- Key benefits\n- Common challenges\n- Best practices\n- Expert insights\n\nTarget audience: Professionals interested in [Topic]"
                },
                social: {
                    title: "[Platform] post: [Topic] tips",
                    description: "Eye-catching social media post highlighting:\n- A quick tip about [Topic]\n- Engaging question to encourage comments\n- Relevant hashtags\n\nInclude strong visual element"
                },
                email: {
                    title: "[Month] Newsletter: [Topic] Updates",
                    description: "Email newsletter with:\n- Main topic: [Topic]\n- 3-5 valuable insights\n- Call-to-action: [Specify]\n\nPersonal tone, focused on value to subscriber"
                },
                video: {
                    title: "How to [Action] with [Topic] - Video Tutorial",
                    description: "Video content plan:\n- Hook: Quick intro to problem (0:00-0:30)\n- Main content: Step-by-step tutorial (0:30-4:00)\n- Summary and call-to-action (4:00-5:00)\n\nVisual requirements: [Specify]"
                }
            };

            // Get the template for selected content type
            const template = templates[contentType] || templates.blog;

            // Apply the template if fields are empty or user confirms replacement
            if (!titleInput.value.trim() || confirm('Replace current title with template?')) {
                titleInput.value = template.title;
            }

            if (!descriptionInput.value.trim() || confirm('Replace current description with template?')) {
                descriptionInput.value = template.description;
            }
        }

        // Add styles for week view
        document.head.insertAdjacentHTML('beforeend', `
<style>
.week-header {
    grid-column: 1 / -1;
    padding: 1rem 0;
    text-align: center;
    background-color: rgba(15, 23, 42, 0.5);
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    margin-bottom: 1rem;
}

.week-header h4 {
    margin: 0;
    color: #38BDF8;
}

.week-day-container {
    display: flex;
    flex-direction: column;
    min-height: 150px;
    background-color: rgba(255, 255, 255, 0.02);
    border-radius: 8px;
    margin-bottom: 1rem;
    overflow: hidden;
    border: 1px solid rgba(255, 255, 255, 0.05);
}

.week-day-container.today {
    background-color: rgba(56, 189, 248, 0.05);
    border-color: rgba(56, 189, 248, 0.2);
}

.week-day-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.75rem 1rem;
    background-color: rgba(15, 23, 42, 0.7);
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.week-day-name {
    color: #FFFFFF;
    font-weight: 600;
}

.week-day-date {
    margin-left: 0.5rem;
    color: #94A3B8;
}

.week-add-btn {
    width: 24px;
    height: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
    opacity: 1;
}

.week-day-content {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
    padding: 0.75rem;
    overflow-y: auto;
    max-height: 250px;
}

.week-content-item {
    padding: 0.75rem;
    border-radius: 6px;
    cursor: pointer;
    transition: all var(--transition-speed) ease;
}

.week-content-item:hover {
    transform: translateY(-2px);
}

.week-item-title {
    font-weight: 600;
    margin-bottom: 0.25rem;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.week-item-meta {
    font-size: 0.75rem;
    color: #94A3B8;
}

.empty-day-indicator {
    text-align: center;
    padding: 1rem;
    font-size: 0.85rem;
    font-style: italic;
    color: #94A3B8;
}

@media (max-width: 768px) {
    /* Responsive adjustments for week view */
    .week-day-container {
        flex-direction: column;
        margin-bottom: 1.5rem;
    }
    
    .week-day-content {
        max-height: none;
    }
}
</style>
`);

        // Add styles for list view
        document.head.insertAdjacentHTML('beforeend', `
<style>
.list-month-selector {
    grid-column: 1 / -1;
    padding: 1rem 0;
    text-align: center;
    background-color: rgba(15, 23, 42, 0.5);
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    margin-bottom: 1rem;
}

.list-month-selector h4 {
    margin: 0;
    color: #38BDF8;
}

.list-filters {
    display: flex;
    justify-content: center;
    display: flex;
    flex-direction: column;
    gap: 1rem;
    padding: 1rem;
    overflow-y: auto;
    max-height: 500px;
}

.list-date-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.75rem 1rem;
    background-color: rgba(15, 23, 42, 0.7);
    border-radius: 6px;
    border: 1px solid rgba(255, 255, 255, 0.1);
}

.list-date-header.today {
    background-color: rgba(56, 189, 248, 0.1);
    border-color: rgba(56, 189, 248, 0.3);
}

.list-date {
    font-weight: 600;
    color: #38BDF8;
}

.list-add-btn {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1rem;
    border-radius: 6px;
    background-color: rgba(255, 255, 255, 0.05);
    color: #38BDF8;
    border: 1px solid rgba(56, 189, 248, 0.3);
    cursor: pointer;
    transition: all var(--transition-speed) ease;
}

.list-add-btn:hover {
    background-color: rgba(56, 189, 248, 0.1);
}

.list-date-items {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
    padding: 0.75rem 1rem;
    background-color: rgba(255, 255, 255, 0.03);
    border-radius: 6px;
    border: 1px solid rgba(255, 255, 255, 0.05);
}

.list-content-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 0.75rem 1rem;
    border-radius: 6px;
    background-color: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.1);
    cursor: pointer;
    transition: all var(--transition-speed) ease;
}

.list-content-item:hover {
    background-color: rgba(255, 255, 255, 0.1);
}

.list-item-icon {
    font-size: 1.5rem;
    color: #38BDF8;
}

.list-item-details {
    flex: 1;
}

.list-item-title {
    font-weight: 600;
    margin-bottom: 0.25rem;
}

.list-item-description {
    font-size: 0.85rem;
    color: #94A3B8;
}

.list-item-actions {
    display: flex;
    gap: 0.5rem;
}

.list-item-actions button {
    background: none;
    border: none;
    color: #FFFFFF;
    cursor: pointer;
    transition: all var(--transition-speed) ease;
}

.list-item-actions button:hover {
    color: #38BDF8;
}

.list-empty-message {
    text-align: center;
    padding: 1rem;
    font-size: 0.9rem;
    color: #94A3B8;
}

.add-new-content-button {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1rem;
    border-radius: 6px;
    background-color: rgba(255, 255, 255, 0.05);
    color: #38BDF8;
    border: 1px solid rgba(56, 189, 248, 0.3);
    cursor: pointer;
    transition: all var(--transition-speed) ease;
}

.add-new-content-button:hover {
    background-color: rgba(56, 189, 248, 0.1);
}
</style>
`);

        // Initialize analytics and export functionality
        function initAnalyticsAndExport() {
            if (!exportCalendarBtn || !viewAnalyticsBtn) return;

            // Set up event listeners
            viewAnalyticsBtn.addEventListener('click', openAnalyticsDashboard);
            exportCalendarBtn.addEventListener('click', openExportModal);

            if (closeAnalyticsModalBtn) {
                closeAnalyticsModalBtn.addEventListener('click', () => {
                    analyticsModal.classList.add('hidden');
                });
            }

            // Add event listeners for all export modal close buttons
            const closeExportModalBtns = document.querySelectorAll('.close-export-modal');
            closeExportModalBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    exportModal.classList.add('hidden');
                });
            });

            if (confirmExportBtn) {
                confirmExportBtn.addEventListener('click', exportCalendarData);
            }

            // Close modals when clicking outside
            window.addEventListener('click', (e) => {
                if (e.target === analyticsModal) {
                    analyticsModal.classList.add('hidden');
                }
                if (e.target === exportModal) {
                    exportModal.classList.add('hidden');
                }
                if (e.target === performanceModal) {
                    performanceModal.classList.add('hidden');
                }
            });

            // Set default date range for export (current month)
            if (exportStartDate && exportEndDate) {
                const now = new Date();
                const firstDay = new Date(now.getFullYear(), now.getMonth(), 1);
                const lastDay = new Date(now.getFullYear(), now.getMonth() + 1, 0);

                exportStartDate.value = firstDay.toISOString().split('T')[0];
                exportEndDate.value = lastDay.toISOString().split('T')[0];
            }
        }

        // Open analytics dashboard
        function openAnalyticsDashboard() {
            if (!analyticsModal) return;

            // Generate analytics data
            generateAnalytics();

            // Show the modal
            analyticsModal.classList.remove('hidden');
        }

        // Generate analytics data and visualizations
        function generateAnalytics() {
            // Calculate analytics metrics
            const totalContent = contentPlan.length;
            const currentMonth = new Date().getMonth();
            const currentYear = new Date().getFullYear();

            const thisMonthContent = contentPlan.filter(item => {
                const itemDate = new Date(item.date);
                return itemDate.getMonth() === currentMonth && itemDate.getFullYear() === currentYear;
            }).length;

            // Calculate weekly average (over last 4 weeks)
            const fourWeeksAgo = new Date();
            fourWeeksAgo.setDate(fourWeeksAgo.getDate() - 28);

            const recentContent = contentPlan.filter(item => {
                const itemDate = new Date(item.date);
                return itemDate >= fourWeeksAgo;
            });

            const weeklyAvg = recentContent.length / 4;

            // Update analytics cards
            document.getElementById('total-content-count').textContent = totalContent;
            document.getElementById('month-content-count').textContent = thisMonthContent;
            document.getElementById('avg-weekly-content').textContent = weeklyAvg.toFixed(1);

            // Determine content health status
            let healthStatus = 'Good';
            let healthLabel = 'Well distributed';

            if (totalContent === 0) {
                healthStatus = 'No Data';
                healthLabel = 'Add content to see health';
                document.getElementById('content-health-status').style.color = '#94A3B8';
            } else if (weeklyAvg < 1) {
                healthStatus = 'Low';
                healthLabel = 'Increase frequency';
                document.getElementById('content-health-status').style.color = '#EF4444';
            } else if (getContentConsistency() < 0.5) {
                healthStatus = 'Inconsistent';
                healthLabel = 'Distribute more evenly';
                document.getElementById('content-health-status').style.color = '#f59e0b';
            } else {
                document.getElementById('content-health-status').style.color = '#10B981';
            }

            document.getElementById('content-health-status').textContent = healthStatus;
            document.getElementById('content-health-label').textContent = healthLabel;

            // Generate content type chart
            generateContentTypeChart();

            // Generate heatmap
            generateContentHeatmap();

            // Generate insights
            generateContentInsights();
        }

        // Calculate content consistency score (0-1)
        function getContentConsistency() {
            if (contentPlan.length === 0) return 0;

            // Look at weekly distribution over past 12 weeks
            const now = new Date();
            const twelveWeeksAgo = new Date();
            twelveWeeksAgo.setDate(twelveWeeksAgo.getDate() - 84);

            // Group content by week
            const weekCounts = {};

            contentPlan.forEach(item => {
                const itemDate = new Date(item.date);
                if (itemDate >= twelveWeeksAgo && itemDate <= now) {
                    // Get week number
                    const weekStart = new Date(itemDate);
                    weekStart.setDate(weekStart.getDate() - weekStart.getDay());
                    const weekKey = weekStart.toISOString().split('T')[0];

                    weekCounts[weekKey] = (weekCounts[weekKey] || 0) + 1;
                }
            });

            // Calculate consistency score
            const weekCountValues = Object.values(weekCounts);

            if (weekCountValues.length === 0) return 0;

            // If we have content in less than 4 weeks, penalize consistency
            if (weekCountValues.length < 4) return 0.3;

            // Calculate standard deviation
            const avg = weekCountValues.reduce((sum, val) => sum + val, 0) / weekCountValues.length;
            const squareDiffs = weekCountValues.map(val => Math.pow(val - avg, 2));
            const avgSquareDiff = squareDiffs.reduce((sum, val) => sum + val, 0) / squareDiffs.length;
            const stdDev = Math.sqrt(avgSquareDiff);

            // Calculate coefficient of variation (lower is more consistent)
            const cv = stdDev / avg;

            // Convert to a 0-1 consistency score (1 is most consistent)
            const consistencyScore = Math.max(0, Math.min(1, 1 - cv));

            return consistencyScore;
        }

        // Generate content type chart
        function generateContentTypeChart() {
            const chartContainer = document.querySelector('.chart-bars');
            if (!chartContainer) return;

            // Clear previous chart
            chartContainer.innerHTML = '';

            // Count content by type
            const typeCounts = {};

            contentPlan.forEach(item => {
                typeCounts[item.type] = (typeCounts[item.type] || 0) + 1;
            });

            // Define colors for content types
            const typeColors = {
                blog: '#6366f1',
                social: '#ef4444',
                email: '#10b981',
                video: '#f59e0b'
            };

            // Create bars for each content type
            Object.keys(typeCounts).forEach(type => {
                const count = typeCounts[type];
                const bar = document.createElement('div');
                bar.classList.add('chart-bar');

                // Calculate height percentage (max 90%)
                const maxCount = Math.max(...Object.values(typeCounts));
                const heightPercent = (count / maxCount) * 90;

                bar.style.height = `${heightPercent}%`;
                bar.style.background = `linear-gradient(to top, ${typeColors[type] || '#38bdf8'}, ${adjustColorBrightness(typeColors[type] || '#38bdf8', 40)})`;
                bar.setAttribute('data-value', count);
                bar.setAttribute('data-label', capitalizeFirstLetter(type));

                chartContainer.appendChild(bar);
            });

            // Create legend
            const legendContainer = document.querySelector('.chart-legend');
            if (legendContainer) {
                legendContainer.innerHTML = '';

                Object.keys(typeColors).forEach(type => {
                    if (typeCounts[type]) {
                        const legendItem = document.createElement('div');
                        legendItem.classList.add('legend-item');

                        const colorBox = document.createElement('div');
                        colorBox.classList.add('legend-color');
                        colorBox.style.backgroundColor = typeColors[type];

                        const label = document.createElement('span');
                        label.textContent = capitalizeFirstLetter(type);

                        legendItem.appendChild(colorBox);
                        legendItem.appendChild(label);
                        legendContainer.appendChild(legendItem);
                    }
                });
            }
        }

        // Generate content heatmap
        function generateContentHeatmap() {
            const heatmapContainer = document.querySelector('.heatmap-calendar');
            if (!heatmapContainer) return;

            // Clear previous heatmap
            heatmapContainer.innerHTML = '';

            // Get date range for heatmap (current month and next month)
            const now = new Date();
            const startDate = new Date(now.getFullYear(), now.getMonth(), 1);
            const endDate = new Date(now.getFullYear(), now.getMonth() + 2, 0);

            // Create day cells
            const dayMilliseconds = 24 * 60 * 60 * 1000;
            for (let d = new Date(startDate); d <= endDate; d = new Date(d.getTime() + dayMilliseconds)) {
                // Skip days to align with day of week (0 = Sunday)
                if (d.getDate() === 1) {
                    const firstDay = d.getDay();
                    for (let i = 0; i < firstDay; i++) {
                        const emptyCell = document.createElement('div');
                        emptyCell.style.visibility = 'hidden';
                        heatmapContainer.appendChild(emptyCell);
                    }
                }

                const dateString = d.toISOString().split('T')[0];
                const dayContent = getContentForDate(dateString);

                const cell = document.createElement('div');
                cell.classList.add('heatmap-cell');

                // Set color based on content count
                const intensity = Math.min(dayContent.length, 5); // Cap at 5 for color intensity

                if (intensity === 0) {
                    cell.style.backgroundColor = 'rgba(255, 255, 255, 0.03)';
                } else {
                    // Use a color scale from light to dark based on count
                    const opacity = 0.2 + (intensity * 0.15);
                    cell.style.backgroundColor = `rgba(56, 189, 248, ${opacity})`;
                }

                // Add tooltip with date and content count
                const formattedDate = d.toLocaleDateString('en-US', {
                    weekday: 'short',
                    month: 'short',
                    day: 'numeric'
                });

                cell.setAttribute('data-tooltip', `${formattedDate}: ${dayContent.length} items`);

                if (d.toDateString() === new Date().toDateString()) {
                    cell.style.border = '2px solid #38bdf8';
                }

                heatmapContainer.appendChild(cell);
            }
        }

        // Generate content insights
        function generateContentInsights() {
            const insightsContainer = document.getElementById('analytics-insights');
            if (!insightsContainer) return;

            // Clear previous insights
            insightsContainer.innerHTML = '';

            const insights = [];

            // No content insight
            if (contentPlan.length === 0) {
                insights.push('Start adding content to see personalized insights');
            } else {
                // Calculate content type distribution
                const typeCounts = {};
                contentPlan.forEach(item => {
                    typeCounts[item.type] = (typeCounts[item.type] || 0) + 1;
                });

                const totalContent = contentPlan.length;

                // Content type distribution insights
                const contentTypes = Object.keys(typeCounts);
                if (contentTypes.length < 3 && totalContent > 5) {
                    insights.push('Consider diversifying your content types for better engagement');
                }

                // Check for dominant content type
                const dominantType = contentTypes.find(type => typeCounts[type] / totalContent > 0.7);
                if (dominantType && totalContent > 5) {
                    insights.push(`Your content is heavily focused on ${dominantType}. Consider balancing with other content types.`);
                }

                // Check content consistency
                const consistencyScore = getContentConsistency();
                if (consistencyScore < 0.4 && totalContent > 5) {
                    insights.push('Your content schedule is inconsistent. Try to publish more regularly for better audience engagement.');
                } else if (consistencyScore > 0.8 && totalContent > 10) {
                    insights.push('Great job maintaining a consistent content schedule!');
                }

                // Check for content gaps
                const today = new Date();
                const nextTwoWeeks = new Date();
                nextTwoWeeks.setDate(today.getDate() + 14);

                const upcomingContent = contentPlan.filter(item => {
                    const itemDate = new Date(item.date);
                    return itemDate >= today && itemDate <= nextTwoWeeks;
                });

                if (upcomingContent.length === 0 && totalContent > 0) {
                    insights.push('You have no content scheduled for the next two weeks. Consider planning some content soon.');
                } else if (upcomingContent.length > 10) {
                    insights.push('You have a lot of content scheduled in the next two weeks. Ensure you have resources to create quality content.');
                }
            }

            // Add insights to the container
            insights.forEach(insight => {
                const insightItem = document.createElement('li');
                insightItem.textContent = insight;
                insightsContainer.appendChild(insightItem);
            });
        }

        // Open export modal
        function openExportModal() {
            if (!exportModal) return;

            exportModal.classList.remove('hidden');
        }

        // Export calendar data
        function exportCalendarData() {
            // Get selected export format
            const formatRadios = document.querySelectorAll('input[name="export-format"]');
            let selectedFormat = 'csv';

            for (const radio of formatRadios) {
                if (radio.checked) {
                    selectedFormat = radio.value;
                    break;
                }
            }

            // Get date range
            const startDate = exportStartDate?.value ? new Date(exportStartDate.value) : new Date();
            const endDate = exportEndDate?.value ? new Date(exportEndDate.value) : new Date();

            // Filter content by date range
            const filteredContent = contentPlan.filter(item => {
                const itemDate = new Date(item.date);
                return itemDate >= startDate && itemDate <= endDate;
            });

            // Sort by date
            filteredContent.sort((a, b) => new Date(a.date) - new Date(b.date));

            if (selectedFormat === 'csv') {
                exportAsCSV(filteredContent);
            } else if (selectedFormat === 'json') {
                exportAsJSON(filteredContent);
            }

            // Close the modal
            exportModal.classList.add('hidden');
        }

        // Export as CSV
        function exportAsCSV(data) {
            // CSV header
            const csvRows = [];
            csvRows.push('"Title","Date","Type","Description"');

            // Add each content item
            data.forEach(item => {
                const formattedDate = formatDate(item.date);
                const escapedTitle = `"${item.title.replace(/"/g, '""')}"`;
                const escapedDescription = `"${(item.description || '').replace(/"/g, '""')}"`;

                csvRows.push(`${escapedTitle},"${formattedDate}","${item.type}",${escapedDescription}`);
            });

            // Create CSV content
            const csvContent = csvRows.join('\n');

            // Create download link
            downloadFile(csvContent, 'theycal-content-calendar.csv', 'text/csv');
        }

        // Export as JSON
        function exportAsJSON(data) {
            const jsonContent = JSON.stringify(data, null, 2);
            downloadFile(jsonContent, 'theycal-content-calendar.json', 'application/json');
        }

        // Download file helper
        function downloadFile(content, fileName, contentType) {
            const blob = new Blob([content], { type: contentType });
            const url = URL.createObjectURL(blob);

            const downloadLink = document.createElement('a');
            downloadLink.href = url;
            downloadLink.download = fileName;
            downloadLink.style.display = 'none';

            document.body.appendChild(downloadLink);
            downloadLink.click();

            setTimeout(() => {
                document.body.removeChild(downloadLink);
                URL.revokeObjectURL(url);
            }, 100);
        }

        // Helper to adjust color brightness
        function adjustColorBrightness(hex, percent) {
            // Convert hex to RGB
            let r = parseInt(hex.substring(1, 3), 16);
            let g = parseInt(hex.substring(3, 5), 16);
            let b = parseInt(hex.substring(5, 7), 16);

            // Adjust brightness
            r = Math.min(255, Math.floor(r * (1 + percent / 100)));
            g = Math.min(255, Math.floor(g * (1 + percent / 100)));
            b = Math.min(255, Math.floor(b * (1 + percent / 100)));

            // Convert back to hex
            return `#${r.toString(16).padStart(2, '0')}${g.toString(16).padStart(2, '0')}${b.toString(16).padStart(2, '0')}`;
        }

        // Close the performance modal properly
        function openPerformanceModal() {
            if (!performanceModal || !performanceContentSelect) return;

            // Clear previous options
            performanceContentSelect.innerHTML = '';

            // Add a default option
            const defaultOption = document.createElement('option');
            defaultOption.value = '';
            defaultOption.textContent = '-- Select content --';
            defaultOption.disabled = true;
            defaultOption.selected = true;
            performanceContentSelect.appendChild(defaultOption);

            // Sort content plan by date (newest first)
            const sortedContent = [...contentPlan].sort((a, b) => new Date(b.date) - new Date(a.date));

            // Add content items to select
            sortedContent.forEach(item => {
                const option = document.createElement('option');
                option.value = item.id;
                option.textContent = `${item.title} (${formatScheduleDate(item.date)} - ${capitalizeFirstLetter(item.type)})`;
                performanceContentSelect.appendChild(option);
            });

            // Set default date to today
            const performanceDateInput = document.getElementById('performance-date');
            if (performanceDateInput) {
                performanceDateInput.value = new Date().toISOString().split('T')[0];
            }

            // Reset form fields
            const performanceViews = document.getElementById('performance-views');
            const performanceEngagement = document.getElementById('performance-engagement');
            const performanceShares = document.getElementById('performance-shares');
            const performanceComments = document.getElementById('performance-comments');
            const performanceNotes = document.getElementById('performance-notes');

            if (performanceViews) performanceViews.value = '0';
            if (performanceEngagement) performanceEngagement.value = '0';
            if (performanceShares) performanceShares.value = '0';
            if (performanceComments) performanceComments.value = '0';
            if (performanceNotes) performanceNotes.value = '';

            // Show modal
            performanceModal.classList.remove('hidden');
        }

        // Initialize performance tracking functionality with enhanced modal handling
        function initPerformanceTracking() {
            if (!addPerformanceBtn) return;

            // Set up event listeners
            addPerformanceBtn.addEventListener('click', openPerformanceModal);

            if (closePerformanceModalBtn) {
                closePerformanceModalBtn.addEventListener('click', () => {
                    performanceModal.classList.add('hidden');
                });
            }

            // Add event listener for the new close button
            const closePerformanceModalBtns = document.querySelectorAll('.close-performance-modal');
            closePerformanceModalBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    performanceModal.classList.add('hidden');
                });
            });

            if (performanceForm) {
                performanceForm.addEventListener('submit', handlePerformanceSubmit);
            }

            if (refreshPerformanceBtn) {
                refreshPerformanceBtn.addEventListener('click', refreshPerformanceData);
            }

            if (performanceTimeRange) {
                performanceTimeRange.addEventListener('change', refreshPerformanceData);
            }

            if (performanceContentType) {
                performanceContentType.addEventListener('change', refreshPerformanceData);
            }

            // Add event listeners to tab buttons
            tabButtons.forEach(button => {
                button.addEventListener('click', () => {
                    tabButtons.forEach(btn => btn.classList.remove('active'));
                    button.classList.add('active');

                    const metric = button.getAttribute('data-metric');
                    renderTopPerformingContent(metric);
                });
            });

            // Initial render
            refreshPerformanceData();
        }

        // Open the performance modal and populate content select
        function openPerformanceModal() {
            if (!performanceModal || !performanceContentSelect) return;

            // Clear previous options
            performanceContentSelect.innerHTML = '';

            // Add a default option
            const defaultOption = document.createElement('option');
            defaultOption.value = '';
            defaultOption.textContent = '-- Select content --';
            defaultOption.disabled = true;
            defaultOption.selected = true;
            performanceContentSelect.appendChild(defaultOption);

            // Sort content plan by date (newest first)
            const sortedContent = [...contentPlan].sort((a, b) => new Date(b.date) - new Date(a.date));

            // Add content items to select
            sortedContent.forEach(item => {
                const option = document.createElement('option');
                option.value = item.id;
                option.textContent = `${item.title} (${formatScheduleDate(item.date)} - ${capitalizeFirstLetter(item.type)})`;
                performanceContentSelect.appendChild(option);
            });

            // Set default date to today
            const performanceDateInput = document.getElementById('performance-date');
            if (performanceDateInput) {
                performanceDateInput.value = new Date().toISOString().split('T')[0];
            }

            // Reset form fields
            const performanceViews = document.getElementById('performance-views');
            const performanceEngagement = document.getElementById('performance-engagement');
            const performanceShares = document.getElementById('performance-shares');
            const performanceComments = document.getElementById('performance-comments');
            const performanceNotes = document.getElementById('performance-notes');

            if (performanceViews) performanceViews.value = '0';
            if (performanceEngagement) performanceEngagement.value = '0';
            if (performanceShares) performanceShares.value = '0';
            if (performanceComments) performanceComments.value = '0';
            if (performanceNotes) performanceNotes.value = '';

            // Show modal
            performanceModal.classList.remove('hidden');
        }

        // Handle performance data submission
        function handlePerformanceSubmit(e) {
            e.preventDefault();

            // Get form values
            const contentId = performanceContentSelect.value;
            const date = document.getElementById('performance-date').value;
            const views = parseInt(document.getElementById('performance-views').value) || 0;
            const engagement = parseInt(document.getElementById('performance-engagement').value) || 0;
            const shares = parseInt(document.getElementById('performance-shares').value) || 0;
            const comments = parseInt(document.getElementById('performance-comments').value) || 0;
            const notes = document.getElementById('performance-notes').value;

            // Validate inputs
            if (!contentId || !date) {
                alert('Please select content and date');
                return;
            }

            // Find the content item
            const contentItem = contentPlan.find(item => item.id === contentId);
            if (!contentItem) {
                alert('Content not found');
                return;
            }

            // Create performance data entry
            const performanceEntry = {
                id: Date.now().toString(),
                contentId,
                contentTitle: contentItem.title,
                contentType: contentItem.type,
                contentDate: contentItem.date,
                recordDate: date,
                views,
                engagement,
                shares,
                comments,
                notes,
                timestamp: new Date().toISOString()
            };

            // Add to performance data
            performanceData.push(performanceEntry);

            // Save to localStorage
            localStorage.setItem('performanceData', JSON.stringify(performanceData));

            // Update UI
            refreshPerformanceData();

            // Close modal
            performanceModal.classList.add('hidden');

            // Show success message
            showToast('Performance data added successfully', 'success');
        }

        // Refresh performance data display (remove animation)
        function refreshPerformanceData() {
            // Get filter values
            const daysFilter = parseInt(performanceTimeRange?.value) || 30;
            const contentTypeFilter = performanceContentType?.value || 'all';

            // Filter data based on time range
            const filteredData = filterPerformanceData(daysFilter, contentTypeFilter);

            // Calculate metrics
            const metrics = calculatePerformanceMetrics(filteredData);

            // Update metric cards
            updateMetricDisplays(metrics);

            // Generate charts
            generatePerformanceCharts(filteredData);

            // Display top performing content (default to views)
            renderTopPerformingContent('views', filteredData);
        }

        // Filter performance data based on criteria
        function filterPerformanceData(days, contentType) {
            const cutoffDate = new Date();
            cutoffDate.setDate(cutoffDate.getDate() - days);

            return performanceData.filter(item => {
                const recordDate = new Date(item.recordDate);
                const matchesTime = days === 'all' || recordDate >= cutoffDate;
                const matchesType = contentType === 'all' || item.contentType === contentType;

                return matchesTime && matchesType;
            });
        }

        // Calculate performance metrics from filtered data
        function calculatePerformanceMetrics(filteredData) {
            // Get total metrics
            const totalViews = filteredData.reduce((sum, item) => sum + item.views, 0);
            const totalEngagement = filteredData.reduce((sum, item) => sum + item.engagement, 0);
            const totalShares = filteredData.reduce((sum, item) => sum + item.shares, 0);
            const totalComments = filteredData.reduce((sum, item) => sum + item.comments, 0);

            // Calculate trends (from prior period)
            const trends = calculatePerformanceTrends(filteredData);

            return {
                views: totalViews,
                engagement: totalEngagement,
                shares: totalShares,
                comments: totalComments,
                trends
            };
        }

        // Calculate trends compared to previous period
        function calculatePerformanceTrends(filteredData) {
            // Sort data by date
            const sortedData = [...filteredData].sort((a, b) => new Date(a.recordDate) - new Date(b.recordDate));

            if (sortedData.length < 2) {
                return {
                    views: 0,
                    engagement: 0,
                    shares: 0,
                    comments: 0
                };
            }

            // Split data into two equal periods
            const midPoint = Math.floor(sortedData.length / 2);
            const recentData = sortedData.slice(midPoint);
            const previousData = sortedData.slice(0, midPoint);

            // Calculate metrics for both periods
            const recentMetrics = {
                views: recentData.reduce((sum, item) => sum + item.views, 0),
                engagement: recentData.reduce((sum, item) => sum + item.engagement, 0),
                shares: recentData.reduce((sum, item) => sum + item.shares, 0),
                comments: recentData.reduce((sum, item) => sum + item.comments, 0)
            };

            const previousMetrics = {
                views: previousData.reduce((sum, item) => sum + item.views, 0),
                engagement: previousData.reduce((sum, item) => sum + item.engagement, 0),
                shares: previousData.reduce((sum, item) => sum + item.shares, 0),
                comments: previousData.reduce((sum, item) => sum + item.comments, 0)
            };

            // Calculate percentage changes
            const calculateChange = (current, previous) => {
                if (previous === 0) return 0;
                return Math.round(((current - previous) / previous) * 100);
            };

            return {
                views: calculateChange(recentMetrics.views, previousMetrics.views),
                engagement: calculateChange(recentMetrics.engagement, previousMetrics.engagement),
                shares: calculateChange(recentMetrics.shares, previousMetrics.shares),
                comments: calculateChange(recentMetrics.comments, previousMetrics.comments)
            };
        }

        // Update metric display values
        function updateMetricDisplays(metrics) {
            // Update metric values
            if (totalViewsElement) totalViewsElement.textContent = formatNumber(metrics.views);
            if (totalEngagementElement) totalEngagementElement.textContent = formatNumber(metrics.engagement);
            if (totalSharesElement) totalSharesElement.textContent = formatNumber(metrics.shares);
            if (totalCommentsElement) totalCommentsElement.textContent = formatNumber(metrics.comments);

            // Update trend indicators
            updateTrendIndicator(viewsTrendElement, metrics.trends.views);
            updateTrendIndicator(engagementTrendElement, metrics.trends.engagement);
            updateTrendIndicator(sharesTrendElement, metrics.trends.shares);
            updateTrendIndicator(commentsTrendElement, metrics.trends.comments);
        }

        // Format large numbers with comma separators
        function formatNumber(num) {
            return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
        }

        // Update trend indicator with correct classes and values
        function updateTrendIndicator(element, trendValue) {
            if (!element) return;

            // Set trend text
            element.textContent = `${Math.abs(trendValue)}%`;

            // Get parent container
            const trendContainer = element.parentElement;
            if (!trendContainer) return;

            // Update classes based on trend direction
            if (trendValue > 0) {
                trendContainer.classList.remove('negative');
                trendContainer.classList.add('positive');
                trendContainer.querySelector('i').className = 'fas fa-arrow-up';
            } else if (trendValue < 0) {
                trendContainer.classList.remove('positive');
                trendContainer.classList.add('negative');
                trendContainer.querySelector('i').className = 'fas fa-arrow-down';
            } else {
                trendContainer.classList.remove('positive', 'negative');
                trendContainer.querySelector('i').className = 'fas fa-minus';
            }
        }

        // Generate performance charts
        function generatePerformanceCharts(filteredData) {
            // Get chart containers
            const trendChartContainer = document.getElementById('performance-trend-chart');
            const typeChartContainer = document.getElementById('content-type-performance-chart');

            if (!trendChartContainer || !typeChartContainer) return;

            // Clear previous charts
            trendChartContainer.innerHTML = '';
            typeChartContainer.innerHTML = '';

            // Generate charts if we have data
            if (filteredData.length > 0) {
                generateTrendChart(trendChartContainer, filteredData);
                generateTypeComparisonChart(typeChartContainer, filteredData);
            } else {
                // Show no data message
                trendChartContainer.innerHTML = '<div class="no-data-message">No performance data available</div>';
                typeChartContainer.innerHTML = '<div class="no-data-message">No performance data available</div>';
            }
        }

        // Generate trend chart showing metrics over time
        function generateTrendChart(container, data) {
            // Group data by week for trend analysis
            const weeklyData = groupDataByWeek(data);

            if (Object.keys(weeklyData).length === 0) {
                container.innerHTML = '<div class="no-data-message">Not enough data for trend analysis</div>';
                return;
            }

            // Create chart elements
            const chartContainer = document.createElement('div');
            chartContainer.classList.add('trend-chart');

            // Create chart header
            const chartHeader = document.createElement('div');
            chartHeader.classList.add('chart-header');
            chartHeader.innerHTML = `
        <div class="chart-legend">
            <div class="legend-item"><span class="legend-color views-color"></span> Views</div>
            <div class="legend-item"><span class="legend-color engagement-color"></span> Engagement</div>
        </div>
    `;

            // Create chart body
            const chartBody = document.createElement('div');
            chartBody.classList.add('chart-body');

            // Add chart columns for each week
            const weeks = Object.keys(weeklyData).sort();

            weeks.forEach(week => {
                const weekData = weeklyData[week];
                const maxValue = Math.max(weekData.views, weekData.engagement);

                // Calculate height percentages
                const viewsHeight = maxValue > 0 ? (weekData.views / maxValue) * 100 : 0;
                const engagementHeight = maxValue > 0 ? (weekData.engagement / maxValue) * 100 : 0;

                const column = document.createElement('div');
                column.classList.add('chart-column');
                column.innerHTML = `
            <div class="chart-bars">
                <div class="chart-bar views-bar" style="height: ${viewsHeight}%" title="Views: ${weekData.views}"></div>
                <div class="chart-bar engagement-bar" style="height: ${engagementHeight}%" title="Engagement: ${weekData.engagement}"></div>
            </div>
            <div class="chart-label">${formatWeekLabel(week)}</div>
        `;

                chartBody.appendChild(column);
            });

            // Assemble chart
            chartContainer.appendChild(chartHeader);
            chartContainer.appendChild(chartBody);
            container.appendChild(chartContainer);
        }

        // Generate content type comparison chart
        function generateTypeComparisonChart(container, data) {
            // Group data by content type
            const typeData = {};

            data.forEach(item => {
                if (!typeData[item.contentType]) {
                    typeData[item.contentType] = {
                        views: 0,
                        engagement: 0,
                        shares: 0,
                        comments: 0
                    };
                }

                typeData[item.contentType].views += item.views;
                typeData[item.contentType].engagement += item.engagement;
                typeData[item.contentType].shares += item.shares;
                typeData[item.contentType].comments += item.comments;
            });

            if (Object.keys(typeData).length === 0) {
                container.innerHTML = '<div class="no-data-message">No data available for comparison</div>';
                return;
            }

            // Create chart elements
            const chartContainer = document.createElement('div');
            chartContainer.classList.add('type-comparison-chart');

            // Create chart body
            const chartBody = document.createElement('div');
            chartBody.classList.add('chart-body');

            // Add chart sections for each content type
            Object.keys(typeData).forEach(type => {
                const typeMetrics = typeData[type];

                // Calculate average engagement rate (engagement / views)
                const engagementRate = typeMetrics.views > 0
                    ? (typeMetrics.engagement / typeMetrics.views) * 100
                    : 0;

                const typeSection = document.createElement('div');
                typeSection.classList.add('type-section');
                typeSection.innerHTML = `
            <div class="type-label">${capitalizeFirstLetter(type)}</div>
            <div class="type-metrics">
                <div class="type-metric">
                    <div class="metric-label">Views</div>
                    <div class="metric-value">${formatNumber(typeMetrics.views)}</div>
                </div>
                <div class="type-metric">
                    <div class="metric-label">Engagement Rate</div>
                    <div class="metric-value">${engagementRate.toFixed(1)}%</div>
                </div>
            </div>
            <div class="engagement-bar-container">
                <div class="engagement-bar" style="width: ${Math.min(engagementRate * 5, 100)}%"></div>
            </div>
        `;

                chartBody.appendChild(typeSection);
            });

            chartContainer.appendChild(chartBody);
            container.appendChild(chartContainer);
        }

        // Group performance data by week
        function groupDataByWeek(data) {
            const weeklyData = {};

            data.forEach(item => {
                const date = new Date(item.recordDate);
                const weekStart = new Date(date);
                weekStart.setDate(date.getDate() - date.getDay()); // Set to Sunday
                const weekKey = weekStart.toISOString().split('T')[0];

                if (!weeklyData[weekKey]) {
                    weeklyData[weekKey] = {
                        views: 0,
                        engagement: 0,
                        shares: 0,
                        comments: 0,
                        count: 0
                    };
                }

                weeklyData[weekKey].views += item.views;
                weeklyData[weekKey].engagement += item.engagement;
                weeklyData[weekKey].shares += item.shares;
                weeklyData[weekKey].comments += item.comments;
                weeklyData[weekKey].count++;
            });

            return weeklyData;
        }

        // Format week label for chart (e.g., "Jun 12")
        function formatWeekLabel(dateString) {
            const date = new Date(dateString);
            const month = date.toLocaleString('default', { month: 'short' });
            const day = date.getDate();
            return `${month} ${day}`;
        }

        // Render top performing content list based on metric
        function renderTopPerformingContent(metric = 'views', filteredData) {
            if (!topContentList) return;

            // Clear previous content
            topContentList.innerHTML = '';

            if (filteredData.length === 0) {
                topContentList.innerHTML = '<div class="no-data-message">No performance data available</div>';
                return;
            }

            // Group data by content
            const contentPerformance = {};

            filteredData.forEach(item => {
                if (!contentPerformance[item.contentId]) {
                    contentPerformance[item.contentId] = {
                        id: item.contentId,
                        title: item.contentTitle,
                        type: item.contentType,
                        date: item.contentDate,
                        views: 0,
                        engagement: 0,
                        shares: 0,
                        comments: 0,
                        lastRecorded: item.recordDate
                    };
                }

                contentPerformance[item.contentId].views += item.views;
                contentPerformance[item.contentId].engagement += item.engagement;
                contentPerformance[item.contentId].shares += item.shares;
                contentPerformance[item.contentId].comments += item.comments;

                // Update last recorded date if newer
                if (new Date(item.recordDate) > new Date(contentPerformance[item.contentId].lastRecorded)) {
                    contentPerformance[item.contentId].lastRecorded = item.recordDate;
                }
            });

            // Convert to array and sort by selected metric
            const sortedContent = Object.values(contentPerformance)
                .sort((a, b) => b[metric] - a[metric])
                .slice(0, 5); // Show top 5

            // Generate list items
            sortedContent.forEach(content => {
                const listItem = document.createElement('div');
                listItem.classList.add('top-content-item');

                // Get icon based on content type
                let typeIcon = '';
                switch (content.type) {
                    case 'blog':
                        typeIcon = '<i class="fas fa-file-alt"></i>';
                        break;
                    case 'social':
                        typeIcon = '<i class="fas fa-share-alt"></i>';
                        break;
                    case 'email':
                        typeIcon = '<i class="fas fa-envelope"></i>';
                        break;
                    case 'video':
                        typeIcon = '<i class="fas fa-video"></i>';
                        break;
                    default:
                        typeIcon = '<i class="fas fa-file"></i>';
                }

                listItem.innerHTML = `
            <div class="content-rank">${sortedContent.indexOf(content) + 1}</div>
            <div class="content-info">
                <div class="content-title">${content.title}</div>
                <div class="content-meta">
                    <span class="content-type">${typeIcon} ${capitalizeFirstLetter(content.type)}</span>
                    <span class="content-date"><i class="far fa-calendar-alt"></i> ${formatScheduleDate(content.date)}</span>
                </div>
            </div>
            <div class="content-metric">
                <div class="metric-value">${formatNumber(content[metric])}</div>
                <div class="metric-label">${capitalizeFirstLetter(metric)}</div>
            </div>
        `;

                topContentList.appendChild(listItem);
            });
        }

        // Show toast notification
        function showToast(message, type = 'info') {
            // Remove existing toast
            const existingToast = document.querySelector('.toast-notification');
            if (existingToast) {
                existingToast.remove();
            }

            // Create toast element
            const toast = document.createElement('div');
            toast.classList.add('toast-notification', `toast-${type}`);
            toast.innerHTML = `
        <div class="toast-icon">
            <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-info-circle'}"></i>
        </div>
        <div class="toast-message">${message}</div>
    `;

            // Add to document
            document.body.appendChild(toast);

            // Show toast
            setTimeout(() => {
                toast.classList.add('show');
            }, 10);

            // Remove after delay
            setTimeout(() => {
                toast.classList.remove('show');
                setTimeout(() => {
                    toast.remove();
                }, 300);
            }, 3000);
        }
    </script>

</body>

</html>