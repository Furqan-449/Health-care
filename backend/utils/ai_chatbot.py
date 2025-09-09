import requests
import json


def chat_with_ai(user_message):
    url = "http://localhost:11434/api/chat"
    payload = {
        "model": "phi3", 
        "messages": [
            {
                "role": "system",
                "content": "You are a professional medical assistant. Provide concise, evidence-based answers. Say 'I cannot diagnose' for medical queries.",
            },
            {"role": "user", "content": user_message},
        ],
        "options": {
            "temperature": 0.3,  
            "num_ctx": 1024, 
            "num_threads": 2,  
        },
        "stream": False,
    }

    try:
        # Debug request
        print(f"Request to {url}:\n{json.dumps(payload, indent=2)}")

        response = requests.post(url, json=payload, timeout=60) 
        response.raise_for_status()

        data = response.json()
        if not data.get("message"):
            raise ValueError("Missing 'message' in response")

        return data["message"]["content"]

    except requests.exceptions.ConnectionError:
        return "Error: Ollama server not running. Start it with 'ollama serve' in CMD."
    except requests.exceptions.Timeout:
        return (
            "Error: Request timed out. Try reducing 'num_ctx' or close background apps."
        )
    except Exception as e:
        print(f"API Error: {type(e).__name__}: {str(e)}")
        return f"Error processing request: {str(e)}"
