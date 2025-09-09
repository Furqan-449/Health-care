// Drug Monitoring Logic
const medicationForm = document.getElementById('add-medication-form');
const medicationTable = document.getElementById('medication-table').getElementsByTagName('tbody')[0];
const reminderList = document.getElementById('reminder-list');

medicationForm.addEventListener('submit', function (e) {
  e.preventDefault();

  // Get form values
  const name = document.getElementById('medication-name').value;
  const dosage = document.getElementById('dosage').value;
  const frequency = document.getElementById('frequency').value;
  const time = document.getElementById('time').value;

  // Add medication to the table
  const newRow = medicationTable.insertRow();
  newRow.innerHTML = `
    <td>${name}</td>
    <td>${dosage}</td>
    <td>${frequency}</td>
    <td>${time}</td>
    <td><button class="delete-btn">Delete</button></td>
  `;

  // Add reminder
  const reminderItem = document.createElement('li');
  reminderItem.textContent = `Take ${name} (${dosage}) at ${time}`;
  reminderList.appendChild(reminderItem);

  // Clear form
  medicationForm.reset();
});

// Delete medication
medicationTable.addEventListener('click', function (e) {
  if (e.target.classList.contains('delete-btn')) {
    const row = e.target.closest('tr');
    row.remove();
  }
});