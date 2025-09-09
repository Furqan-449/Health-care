// Example: Send symptoms data to the backend
document
  .getElementById("symptomsForm")
  .addEventListener("submit", function (event) {
    event.preventDefault(); // Prevent form submission

    const symptom = document.getElementById("symptom").value;

    fetch("http://127.0.0.1:5000/symptoms", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ symptom_description: symptom, user_id: 1 }), // Replace with actual user ID
    })
      .then((response) => response.json())
      .then((data) => {
        console.log("Success:", data);
        alert("Symptoms recorded successfully!");
      })
      .catch((error) => {
        console.error("Error:", error);
        alert("Failed to record symptoms.");
      });
  });
