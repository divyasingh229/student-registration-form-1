
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration | ApplyNow</title>

    <link rel="stylesheet" href="style.css">

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="script.js" defer></script>
</head>

<body>

<header class="navbar">
    <div class="logo">Apply<span>Now.</span></div>
    <nav>
        <a href="#home">Home</a>
        <a href="#application">Application</a>
        <a href="#about">About</a>
    </nav>
</header>

<section class="hero" id="home">
    <div class="hero-content">
        <span class="tag">STUDENT ADMISSION PORTAL</span>
        <h1>Start Your Journey<br>With <span>Us.</span></h1>
        <p>
            Take the first step towards your future.
            Complete your online application form with
            accurate information.
        </p>
        <a href="#application" class="hero-btn">Apply Now →</a>
    </div>

    <div class="hero-card">
        <div class="hero-icon">🎓</div>
        <h3>Your Future Starts Here</h3>
        <p>One application. Endless possibilities.</p>
        <div class="hero-line"></div>
        <div class="hero-stat">
            <span>✓</span> Simple online registration
        </div>
        <div class="hero-stat">
            <span>✓</span> Easy application process
        </div>
        <div class="hero-stat">
            <span>✓</span> Instant submission confirmation
        </div>
    </div>
</section>

<main class="form-section" id="application">

    <div class="section-heading">
        <span class="tag">APPLICATION FORM</span>
        <h2>Student Registration</h2>
        <p>Please fill in all the required details carefully.</p>
    </div>

    <form id="registrationForm" action="process.php" method="POST">

        <div class="form-card">

            <div class="card-heading">
                <span class="number">01</span>
                <div>
                    <h3>Personal Information</h3>
                    <p>Enter your basic personal details.</p>
                </div>
            </div>

            <div class="form-grid">

                <div class="form-group">
                    <label for="fullname">Full Name *</label>
                    <input type="text" id="fullname" name="fullname"
                           placeholder="Enter your full name" required
                           maxlength="60">
                </div>

                <div class="form-group">
                    <label for="dob">Date of Birth *</label>
                    <input type="date" id="dob" name="dob" required>
                </div>

                <div class="form-group">
                    <label for="email">Email Address *</label>
                    <input type="email" id="email" name="email"
                           placeholder="example@gmail.com" required
                           maxlength="100">
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number *</label>
                    <input type="tel" id="phone" name="phone"
                           placeholder="10-digit mobile number"
                           maxlength="10" required>
                </div>

                <div class="form-group">
                    <label for="gender">Gender *</label>
                    <select id="gender" name="gender" required>
                        <option value="">Select Gender</option>
                        <option value="Female">Female</option>
                        <option value="Male">Male</option>
                        <option value="Other">Other</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="city">City *</label>
                    <input type="text" id="city" name="city"
                           placeholder="Enter your city" required
                           maxlength="60">
                </div>

                <div class="form-group full-width">
                    <label for="address">Residential Address *</label>
                    <textarea id="address" name="address"
                              placeholder="Enter your complete address"
                              rows="3" maxlength="250" required></textarea>
                </div>

            </div>
        </div>

        <div class="form-card">

            <div class="card-heading">
                <span class="number">02</span>
                <div>
                    <h3>Educational Information</h3>
                    <p>Tell us about your academic background.</p>
                </div>
            </div>

            <div class="form-grid">

                <div class="form-group">
                    <label for="qualification">Last Qualification *</label>
                    <select id="qualification" name="qualification" required>
                        <option value="">Select Qualification</option>
                        <option value="SSLC">SSLC</option>
                        <option value="PUC">PUC / 12th</option>
                        <option value="Diploma">Diploma</option>
                        <option value="Undergraduate">Undergraduate</option>
                        <option value="Graduate">Graduate</option>
                        <option value="Postgraduate">Postgraduate</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="percentage">Percentage / CGPA *</label>
                    <input type="number" id="percentage"
                           name="percentage"
                           placeholder="Enter percentage or CGPA"
                           min="0" max="100" step="0.01" required>
                </div>

                <div class="form-group full-width">
                    <label for="institution">Previous Institution *</label>
                    <input type="text" id="institution" name="institution"
                           placeholder="Enter school or college name"
                           maxlength="120" required>
                </div>

            </div>
        </div>

        <div class="form-card">

            <div class="card-heading">
                <span class="number">03</span>
                <div>
                    <h3>Course Selection</h3>
                    <p>Choose the course you wish to apply for.</p>
                </div>
            </div>

            <div class="form-grid">

                <div class="form-group">
                    <label for="course">Select Course *</label>
                    <select id="course" name="course" required>
                        <option value="">Choose a Course</option>
                        <option value="Computer Science">Computer Science</option>
                        <option value="Information Technology">Information Technology</option>
                        <option value="Electronics">Electronics</option>
                        <option value="Mechanical Engineering">Mechanical Engineering</option>
                        <option value="Business Administration">Business Administration</option>
                        <option value="Commerce">Commerce</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="mode">Study Mode *</label>
                    <select id="mode" name="mode" required>
                        <option value="">Select Study Mode</option>
                        <option value="Regular">Regular</option>
                        <option value="Online">Online</option>
                        <option value="Distance">Distance Learning</option>
                    </select>
                </div>

            </div>
        </div>

        <div class="terms">
            <input type="checkbox" id="terms" name="terms" value="Accepted" required>
            <label for="terms">
                I confirm that the information provided above is
                correct and complete.
            </label>
        </div>

        <div id="errorMessage" class="error-message"></div>

        <button type="submit" class="submit-btn">
            Submit Application <span>→</span>
        </button>

        <p class="form-note">
            🔒 Your information will be used only for this application.
        </p>

    </form>
</main>

<section class="about" id="about">
    <h2>Making Applications Simple.</h2>
    <p>
        Our online registration portal provides a simple and
        convenient way for students to submit their applications.
        Fill in your details and complete your registration online.
    </p>
</section>

<footer>
    <div class="logo">Apply<span>Now.</span></div>
    <p>© 2026 ApplyNow. Student Registration Portal.</p>
    <p>Designed as an academic web technology project.</p>
</footer>

</body>
</html>
