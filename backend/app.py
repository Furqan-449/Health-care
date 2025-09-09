from flask import Flask, jsonify
from flask_cors import CORS
from dotenv import load_dotenv
import os

# Load environment variables
load_dotenv()

# Initialize Flask app
app = Flask(__name__)
CORS(app)

# ... rest of your app.py code ...
from flask import Flask, jsonify
from flask_cors import CORS  # Import CORS
from routes.symptoms_routes import symptoms_bp
# from routes.appointment_routes import appointment_bp
# from routes.profile_routes import profile_bp
# from routes.drug_routes import drug_bp
from routes.chat_routes import chat_bp

# Initialize Flask app
app = Flask(__name__)
CORS(app)  # Enable CORS for all routes

# Register Blueprints (routes)
app.register_blueprint(symptoms_bp)
# app.register_blueprint(appointment_bp)
# app.register_blueprint(profile_bp)
# app.register_blueprint(drug_bp)
app.register_blueprint(chat_bp)


# Error handler for 404 Not Found
@app.errorhandler(404)
def not_found(error):
    return jsonify({"error": "Not Found"}), 404


# Error handler for 500 Internal Server Error
@app.errorhandler(500)
def internal_error(error):
    return jsonify({"error": "Internal Server Error"}), 500


# Run the application
if __name__ == "__main__":
    app.run(debug=True)
