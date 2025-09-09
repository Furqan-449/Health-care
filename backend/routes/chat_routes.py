from flask import Blueprint, request, jsonify
from utils.ai_chatbot import chat_with_ai

chat_bp = Blueprint("chat", __name__)


@chat_bp.route("/chat", methods=["POST"])
def chat():
    data = request.json
    user_message = data.get("message")

    # Get AI response
    ai_response = chat_with_ai(user_message)

    return jsonify({"response": ai_response}), 200
