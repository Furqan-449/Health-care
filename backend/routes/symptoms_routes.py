from flask import Blueprint, request, jsonify
from datetime import datetime

symptoms_bp = Blueprint("symptoms", __name__)


@symptoms_bp.route("/symptoms", methods=["POST"])
def process_symptoms():
    try:
        data = request.get_json()

        # Validate input
        if not data or "symptom_description" not in data:
            return (
                jsonify(
                    {
                        "error": "Invalid input",
                        "message": "Symptom description is required",
                    }
                ),
                400,
            )

        symptom = data["symptom_description"]

        # Process the symptom
        response = analyze_symptom(symptom)

        # Return structured response
        return (
            jsonify(
                {
                    "message": "Symptoms processed successfully",
                    "response": {
                        "analysis": response["analysis"],
                        "category": response["category"],
                        "matched_keywords": response["matched_keywords"],
                        "urgency": response["urgency"],
                    },
                    "timestamp": datetime.now().isoformat(),
                }
            ),
            200,
        )

    except Exception as e:
        return jsonify({"error": "Processing failed", "message": str(e)}), 500


def analyze_symptom(symptom_text):
    """Enhanced symptom analysis with structured response"""
    symptom = symptom_text.lower()

    conditions = [
        {
            "keywords": ["anxious", "anxiety", "nervous", "panic", "worried"],
            "category": "anxiety",
            "analysis": "Potential anxiety symptoms detected",
            "urgency": "moderate",
        },
        {
            "keywords": ["headache", "migraine", "head pain"],
            "category": "headache",
            "analysis": "Headache symptoms detected",
            "urgency": "moderate",
        },
        {
            "keywords": ["depressed", "sad", "hopeless"],
            "category": "mood",
            "analysis": "Possible mood-related symptoms",
            "urgency": "high",
        },
        {
            "keywords": ["fatigue", "tired", "exhausted", "drained"],
            "category": "fatigue",
            "analysis": "Potential fatigue symptoms detected",
            "urgency": "moderate",
        },
        {
            "keywords": ["insomnia", "sleepless", "can't sleep", "restless night"],
            "category": "insomnia",
            "analysis": "Potential sleep-related symptoms detected",
            "urgency": "moderate",
        },
        {
            "keywords": ["stressed", "overwhelmed", "burnout", "pressure"],
            "category": "stress",
            "analysis": "Possible stress symptoms detected",
            "urgency": "high",
        },
        {
            "keywords": ["appetite loss", "weight loss", "not hungry", "no appetite"],
            "category": "appetite",
            "analysis": "Possible appetite-related symptoms detected",
            "urgency": "moderate",
        },
        {
            "keywords": ["chest pain", "tight chest", "heart discomfort"],
            "category": "chest_pain",
            "analysis": "Potential heart or chest-related symptoms detected",
            "urgency": "high",
        },
        {
            "keywords": ["dizzy", "lightheaded", "vertigo", "unsteady"],
            "category": "dizziness",
            "analysis": "Possible balance-related symptoms detected",
            "urgency": "moderate",
        },
        {
            "keywords": ["nausea", "vomiting", "upset stomach", "sick to stomach"],
            "category": "nausea",
            "analysis": "Possible digestive-related symptoms detected",
            "urgency": "moderate",
        },
        {
            "keywords": [
                "memory loss",
                "forgetfulness",
                "trouble concentrating",
                "can't remember",
            ],
            "category": "cognitive",
            "analysis": "Possible cognitive-related symptoms detected",
            "urgency": "moderate",
        },
        {
            "keywords": ["sore throat", "cough", "cold symptoms", "flu-like symptoms"],
            "category": "respiratory",
            "analysis": "Potential respiratory symptoms detected",
            "urgency": "moderate",
        },
        {
            "keywords": ["joint pain", "muscle aches", "stiffness", "swollen joints"],
            "category": "musculoskeletal",
            "analysis": "Possible musculoskeletal symptoms detected",
            "urgency": "moderate",
        },
    ]

    # Find matching condition
    matched_condition = next(
        (
            cond
            for cond in conditions
            if any(keyword.lower() in symptom for keyword in cond["keywords"])
        ),
        None,
    )

    if matched_condition:
        # Get exact matched keywords
        matched_keywords = [kw for kw in matched_condition["keywords"] if kw in symptom]

        return {
            "analysis": matched_condition["analysis"],
            "category": matched_condition["category"],
            "matched_keywords": matched_keywords,
            "urgency": matched_condition["urgency"],
        }
    else:
        return {
            "analysis": "General symptoms noted",
            "category": "general",
            "matched_keywords": [],
            "urgency": "low",
        }

