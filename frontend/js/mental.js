// Mood Tracker Functionality
const moodButtons = document.querySelectorAll(".mood-btn");
const selectedMood = document.getElementById("selected-mood");

moodButtons.forEach((button) => {
  button.addEventListener("click", function () {
    // Remove active class from all buttons
    moodButtons.forEach((btn) => {
      btn.style.transform = "translateY(0)";
      btn.style.boxShadow = "var(--box-shadow)";
    });

    // Add active effect to clicked button
    this.style.transform = "translateY(-3px)";
    this.style.boxShadow = "0 10px 15px -3px rgba(0, 0, 0, 0.2)";

    // Update displayed mood
    const mood = this.getAttribute("data-mood");
    selectedMood.textContent = mood.charAt(0).toUpperCase() + mood.slice(1);

    // Here you could save the mood to a database
    // saveMoodToDatabase(mood);
  });
});

// Exercise Instructions
const exerciseButtons = document.querySelectorAll(".exercise-btn");
const exerciseInstruction = document.getElementById("exercise-instruction");

const exercises = {
  breathing: `
  <h4>Breathing Exercise</h4>
  <p>1. Sit comfortably with your back straight</p>
  <p>2. Inhale deeply through your nose for 4 seconds</p>
  <p>3. Hold your breath for 4 seconds</p>
  <p>4. Exhale slowly through your mouth for 6 seconds</p>
  <p>5. Repeat for 5-10 cycles</p>
`,
  mindfulness: `
  <h4>Mindfulness Meditation</h4>
  <p>1. Find a quiet place and sit comfortably</p>
  <p>2. Close your eyes and focus on your breath</p>
  <p>3. When your mind wanders, gently bring focus back to breathing</p>
  <p>4. Start with 5 minutes daily, gradually increasing time</p>
`,
  cbt: `
  <h4>CBT Thought Record</h4>
  <p>1. Identify a negative thought</p>
  <p>2. Note the situation that triggered it</p>
  <p>3. Record your emotions and their intensity</p>
  <p>4. Challenge the thought with evidence</p>
  <p>5. Develop a more balanced perspective</p>
`,
};

exerciseButtons.forEach((button) => {
  button.addEventListener("click", function () {
    // Remove active class from all buttons
    exerciseButtons.forEach((btn) => {
      btn.style.transform = "translateY(0)";
      btn.style.boxShadow = "var(--box-shadow)";
    });

    // Add active effect to clicked button
    this.style.transform = "translateY(-3px)";
    this.style.boxShadow = "0 10px 15px -3px rgba(0, 0, 0, 0.2)";

    // Show exercise instructions
    const exercise = this.getAttribute("data-exercise");
    exerciseInstruction.innerHTML = exercises[exercise];
  });
});
