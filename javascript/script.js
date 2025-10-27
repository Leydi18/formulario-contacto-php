document.addEventListener("DOMContentLoaded", function() {
    const form = document.getElementById("contactForm");

    if (form) {
        form.addEventListener("submit", function(event) {
            let valid = true;
            const name = document.getElementById("name").value.trim();
            const email = document.getElementById("email").value.trim();
            const phone = document.getElementById("phone").value.trim();
            const message = document.getElementById("message").value.trim();

            if (name === "") {
                alert("Name is required.");
                valid = false;

            }

            if (email === '') {
                alert("Email is required.");
                valid = false;
            } else if (!validateEmail(email)) {
                alert("Invalid email format.");
                valid = false;
            }
        
            if (phone === '') {
                alert("Phone number is required.");
                valid = false;
            }
            if (message === "") {
                alert("Message is required.");
                valid = false;
            }

            if (!valid) {
                event.preventDefault();
            } else {
                alert("Form submitted successfully!");
            }
        });

        function validateEmail(email) {
            const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return re.test(String(email).toLowerCase());
        }
    }

        const navLinks = document.querySelectorAll('.nav ul li a');
        navLinks.forEach(link => {
            link.addEventListener('mouseover', function() {
                this.style.textDecoration = 'underline';
            });
            link.addEventListener('mouseout', function() {
                this.style.textDecoration = 'none';
            });
        });
    });

