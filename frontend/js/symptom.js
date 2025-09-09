document
  .getElementById("symptomsForm")
  .addEventListener("submit", async function (event) {
    event.preventDefault();

    const form = event.target;
    const resultsDiv = document.getElementById("results");
    const symptomText = document.getElementById("symptom").value;

    // Show loading state
    const submitBtn = form.querySelector("button");
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Analyzing...';

    try {
      const response = await fetch("http://localhost:5000/symptoms", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ symptom_description: symptomText }),
      });

      const data = await response.json();

      if (data.message === "Symptoms processed successfully") {
        // Display results
        document.getElementById("diagnosis").textContent =
          "Analysis: " + data.response.analysis;
        document.getElementById("recommendations").textContent =
          "Recommendation: " + getRecommendation(data.response);

        const urgency = determineUrgency(data.response);
        const urgencyBadge = document.getElementById("urgency");
        urgencyBadge.textContent = `Urgency: ${urgency}`;
        urgencyBadge.className = `urgency-badge ${urgency}`;

        resultsDiv.classList.remove("hidden");
      } else {
        throw new Error(data.error || "Unknown error occurred");
      }
    } catch (error) {
      console.error("Error:", error);
      alert("Failed to analyze symptoms. Please try again.");
    } finally {
      // Reset form
      submitBtn.disabled = false;
      submitBtn.innerHTML = '<i class="fas fa-search"></i> Analyze Symptoms';
    }
  });

function getRecommendation(backendResponse) {
  if (!backendResponse) return "No symptoms analyzed";
  // console.log("Backend Response:", backendResponse);
  const { category, matched_keywords } = backendResponse;
  switch (category) {
    case "anxiety":
      return "Practice deep breathing exercises. Consider mindfulness meditation.";
    case "headache":
      return "Stay hydrated and rest in a quiet, dark room.";
    case "mood":
      return "Reach out to a trusted friend or mental health professional.";
    case "fatigue":
      return "Ensure adequate rest, hydration, and light physical activity.";
    case "insomnia":
      return "Maintain a consistent sleep schedule and avoid screens before bed.";
    case "stress":
      return "Take regular breaks and practice relaxation techniques.";
    case "appetite":
      // Special case for weight loss
      if (matched_keywords.includes("weight loss")) {
        return "Sudden weight loss can be serious. Consult a doctor promptly.";
      }
      return "Focus on small, nutritious meals. Consult a doctor if persistent.";
    case "chest_pain":
      return "Seek medical attention immediately if severe or persistent.";
    case "dizziness":
      return "Sit down, hydrate, and avoid sudden movements.";
    case "nausea":
      return "Try ginger tea, hydration, and rest. Avoid heavy foods.";
    case "cognitive":
      return "Get adequate rest and mental exercise. Consult a doctor if concerned.";
    case "respiratory":
      return "Rest, hydrate, and consider OTC remedies. Seek help if worsening.";
    case "musculoskeletal":
      return "Apply heat/cold therapy and consider pain relievers. See a doctor if persistent.";
    case "general":
      return "Monitor your symptoms. Consult a healthcare provider if they persist.";
    default:
      return "Monitor symptoms. Consult a healthcare provider if they persist.";
  }
}

function determineUrgency(response) {
  if (response) {
    return response.urgency; // return urgency
  }
  return "low"; // default to low if no urgency
}
