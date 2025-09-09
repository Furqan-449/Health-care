// Appointments Logic
const appointmentForm = document.getElementById('schedule-appointment-form');
const appointmentTable = document.getElementById('appointment-table').getElementsByTagName('tbody')[0];
const reminderList = document.getElementById('reminder-list');

appointmentForm.addEventListener('submit', function (e) {
  e.preventDefault();

  // Get form values
  const date = document.getElementById('appointment-date').value;
  const time = document.getElementById('appointment-time').value;
  const doctor = document.getElementById('doctor-name').value;
  const purpose = document.getElementById('purpose').value;

  // Add appointment to the table
  const newRow = appointmentTable.insertRow();
  newRow.innerHTML = `
    <td>${date}</td>
    <td>${time}</td>
    <td>${doctor}</td>
    <td>${purpose}</td>
    <td><button class="delete-btn">Delete</button></td>
  `;

  // Add reminder
  const reminderItem = document.createElement('li');
  reminderItem.textContent = `Appointment with ${doctor} on ${date} at ${time} for ${purpose}`;
  reminderList.appendChild(reminderItem);

  // Clear form
  appointmentForm.reset();
});

// Delete appointment
appointmentTable.addEventListener('click', function (e) {
  if (e.target.classList.contains('delete-btn')) {
    const row = e.target.closest('tr');
    row.remove();
  }
});

// Simple Calendar (for demonstration)
const calendar = document.getElementById('calendar');
const days = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];

days.forEach(day => {
  const dayElement = document.createElement('div');
  dayElement.textContent = day;
  calendar.appendChild(dayElement);
});

for (let i = 1; i <= 31; i++) {
  const dateElement = document.createElement('div');
  dateElement.textContent = i;
  calendar.appendChild(dateElement);
}