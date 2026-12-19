
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Job Application Portal</title>

    <link rel="stylesheet" href="style.css">

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script defer src="script.js"></script>
</head>

<body>

    <header class="header">
        <div class="header-content">
            <h2>CareerConnect</h2>
            <span>Job Application Portal</span>
        </div>
    </header>

    <main class="container">

        <section class="form-heading">
            <p class="eyebrow">YOUR NEXT OPPORTUNITY STARTS HERE</p>
            <h1>Job Application Form</h1>
            <p>Complete the form below to apply for your desired position.</p>
        </section>

        <form id="applicationForm"
              action="process.php"
              method="POST"
              enctype="multipart/form-data"
              novalidate>

            <!-- Personal Information -->
            <section class="form-section">

                <h2>01. Personal Information</h2>

                <div class="form-grid">

                    <div class="form-group">
                        <label for="fullname">Full Name *</label>
                        <input type="text" id="fullname" name="fullname"
                               placeholder="Enter your full name" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email"
                               placeholder="example@gmail.com" required>
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone Number *</label>
                        <input type="tel" id="phone" name="phone"
                               placeholder="Enter phone number"
                               pattern="[0-9]{10}" maxlength="10" required>
                    </div>

                    <div class="form-group">
                        <label for="dob">Date of Birth *</label>
                        <input type="date" id="dob" name="dob" required>
                    </div>

                    <div class="form-group">
                        <label for="gender">Gender *</label>
                        <select id="gender" name="gender" required>
                            <option value="">Select gender</option>
                            <option value="Female">Female</option>
                            <option value="Male">Male</option>
                            <option value="Other">Other</option>
                            <option value="Prefer not to say">Prefer not to say</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="city">City *</label>
                        <input type="text" id="city" name="city"
                               placeholder="Enter your city" required>
                    </div>

                </div>

                <div class="form-group">
                    <label for="address">Full Address *</label>
                    <textarea id="address" name="address"
                              rows="3" placeholder="Enter your full address"
                              required></textarea>
                </div>

            </section>

            <!-- Education Details -->
            <section class="form-section">

                <h2>02. Educational Details</h2>

                <div class="form-grid">

                    <div class="form-group">
                        <label for="qualification">Highest Qualification *</label>
                        <select id="qualification" name="qualification" required>
                            <option value="">Select qualification</option>
                            <option value="SSLC">SSLC</option>
                            <option value="PUC">PUC</option>
                            <option value="Diploma">Diploma</option>
                            <option value="Bachelor's Degree">Bachelor's Degree</option>
                            <option value="Master's Degree">Master's Degree</option>
                            <option value="PhD">PhD</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="specialization">Specialization *</label>
                        <input type="text" id="specialization"
                               name="specialization"
                               placeholder="e.g. Computer Science" required>
                    </div>

                    <div class="form-group">
                        <label for="college">College / University *</label>
                        <input type="text" id="college" name="college"
                               placeholder="Enter institution name" required>
                    </div>

                    <div class="form-group">
                        <label for="graduation">Year of Graduation *</label>
                        <input type="number" id="graduation" name="graduation"
                               min="1950" max="2100"
                               placeholder="e.g. 2026" required>
                    </div>

                </div>

            </section>

            <!-- Job Preferences -->
            <section class="form-section">

                <h2>03. Job Preferences</h2>

                <div class="form-grid">

                    <div class="form-group">
                        <label for="position">Position Applied For *</label>
                        <select id="position" name="position" required>
                            <option value="">Select a position</option>
                            <option value="Software Developer">Software Developer</option>
                            <option value="Web Developer">Web Developer</option>
                            <option value="Frontend Developer">Frontend Developer</option>
                            <option value="Backend Developer">Backend Developer</option>
                            <option value="Data Analyst">Data Analyst</option>
                            <option value="UI/UX Designer">UI/UX Designer</option>
                            <option value="Intern">Intern</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="experience">Work Experience *</label>
                        <select id="experience" name="experience" required>
                            <option value="">Select experience</option>
                            <option value="Fresher">Fresher</option>
                            <option value="Less than 1 year">Less than 1 year</option>
                            <option value="1-2 years">1-2 years</option>
                            <option value="3-5 years">3-5 years</option>
                            <option value="More than 5 years">More than 5 years</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="expected_salary">Expected Salary (per annum)</label>
                        <input type="number" id="expected_salary"
                               name="expected_salary" min="0"
                               placeholder="Enter expected salary">
                    </div>

                    <div class="form-group">
                        <label for="joining">Availability *</label>
                        <select id="joining" name="joining" required>
                            <option value="">Select availability</option>
                            <option value="Immediately">Immediately</option>
                            <option value="Within 15 days">Within 15 days</option>
                            <option value="Within 30 days">Within 30 days</option>
                            <option value="Within 60 days">Within 60 days</option>
                        </select>
                    </div>

                </div>

                <div class="form-group">
                    <label for="skills">Technical Skills *</label>
                    <textarea id="skills" name="skills" rows="3"
                              placeholder="e.g. HTML, CSS, Java, Python, SQL"
                              required></textarea>
                </div>

            </section>

            <!-- Resume Upload -->
            <section class="form-section">

                <h2>04. Resume Upload</h2>

                <div class="form-group">
                    <label for="resume">Upload Resume (PDF/DOC/DOCX) *</label>
                    <input type="file" id="resume" name="resume"
                           accept=".pdf,.doc,.docx" required>
                    <small>Maximum file size: 2 MB.</small>
                </div>

            </section>

            <!-- Declaration -->
            <section class="form-section declaration">

                <label class="checkbox-label">
                    <input type="checkbox" name="declaration"
                           value="Accepted" required>
                    <span>
                        I confirm that the information provided above
                        is true and accurate to the best of my knowledge.
                    </span>
                </label>

            </section>

            <!-- Submit -->
            <div class="submit-area">

                <button type="reset" class="reset-btn">
                    Clear Form
                </button>

                <button type="submit" class="submit-btn">
                    Submit Application
                </button>

            </div>

            <p id="formMessage" role="alert"></p>

        </form>

    </main>

    <footer class="footer">
        © 2026 CareerConnect | Job Application Portal
    </footer>

</body>
</html>
