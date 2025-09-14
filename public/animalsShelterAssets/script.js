
// index

feather.replace();

  // Sidebar toggle
  document.getElementById("sidebarToggle").addEventListener("click", function() {
    document.getElementById("sidebar").classList.toggle("active");
  });


// registration

  function validateForm() {
    // Get form elements
    const shelterName = document.getElementById('shelter_name').value;
    const contactName = document.getElementById('contact_name').value;
    const email = document.getElementById('email').value;
    const contactNumber = document.getElementById('contact_number').value;
    const address = document.getElementById('address').value;

    // Error message element
    const errorMessage = document.getElementById('error-message');

    // Reset error message
    errorMessage.textContent = '';

    // Email validation
    const emailPattern = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;
    if (!email.match(emailPattern)) {
        errorMessage.textContent = 'Please enter a valid email address.';
        return false;
    }

    // Phone number validation (simple format check)
    const phonePattern = /^[0-9]+$/;
    if (!contactNumber.match(phonePattern)) {
        errorMessage.textContent = 'Please enter a valid contact number (numbers only).';
        return false;
    }

    // Ensure all fields are filled out
    if (!shelterName || !contactName || !email || !contactNumber || !address) {
        errorMessage.textContent = 'All fields are required.';
        return false;
    }

    // If all validations pass
    alert('Registration successful!');
    return true;
}


    // list adopter

    function validatePetForm() {
        // Get form data
        const petName = document.getElementById('pet_name').value;
        const age = document.getElementById('age').value;
        const breed = document.getElementById('breed').value;
        const healthStatus = document.getElementById('health_status').value;
        const petImage = document.getElementById('pet_image').value;
        const otherDetails = document.getElementById('other_details').value;
    
        // Error message element
        const errorMessage = document.getElementById('error-message');
    
        // Reset error message
        errorMessage.textContent = '';
    
        // Check if age is a positive number
        if (age <= 0) {
            errorMessage.textContent = 'Please enter a valid age.';
            return false;
        }
    
        // Validate if an image is uploaded
        if (!petImage) {
            errorMessage.textContent = 'Please upload a pet image.';
            return false;
        }
    
        
        return true;  // Allow form submission (for real use, this can be sent to a server)
    }

// pet care
    const careForm = document.getElementById('careForm');
const logList = document.getElementById('logList');

let logs = {};

careForm.addEventListener('submit', function(e) {
  e.preventDefault();

  const animalId = document.getElementById('animalId').value.trim();
  const feeding = document.getElementById('feeding').value.trim();
  const grooming = document.getElementById('grooming').value.trim();
  const medical = document.getElementById('medical').value.trim();

  if (!animalId) {
    alert("Animal ID is required.");
    return;
  }

  logs[animalId] = {
    feeding,
    grooming,
    medical
  };

  careForm.reset();
  renderLogs();
});

function renderLogs() {
  logList.innerHTML = "";

  for (let id in logs) {
    const entry = logs[id];
    const div = document.createElement('div');
    div.className = 'log-entry';

    div.innerHTML = `
      <strong>Animal ID:</strong> ${id} <br>
      <strong>Feeding:</strong> ${entry.feeding || 'N/A'} <br>
      <strong>Grooming:</strong> ${entry.grooming || 'N/A'} <br>
      <strong>Medical:</strong> ${entry.medical || 'N/A'}
    `;

    logList.appendChild(div);
  }
}



// coordinate work