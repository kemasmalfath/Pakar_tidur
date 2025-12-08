import os
import pickle
from flask import Flask, request, jsonify
from flask_cors import CORS

app = Flask(__name__)
CORS(app)

# Path ke model
BASE_DIR = os.path.dirname(os.path.abspath(__file__))
PKL_DIR = os.path.join(BASE_DIR, 'pkl_files')


# Load model dan encoder
def load_models():
    try:
        print("Loading models...")

        # Load encoders
        with open(os.path.join(PKL_DIR, 'encoder_gender.pkl'), 'rb') as f:
            encoder_gender = pickle.load(f)
        print("✅ Gender encoder loaded")

        with open(os.path.join(PKL_DIR, 'encoder_occupation.pkl'), 'rb') as f:
            encoder_occupation = pickle.load(f)
        print("✅ Occupation encoder loaded")

        with open(os.path.join(PKL_DIR, 'encoder_bmi.pkl'), 'rb') as f:
            encoder_bmi = pickle.load(f)
        print("✅ BMI encoder loaded")

        with open(os.path.join(PKL_DIR, 'encoder_sleepdisorder.pkl'), 'rb') as f:
            encoder_sleepdisorder = pickle.load(f)
        print("✅ Sleep disorder encoder loaded")

        # Load Random Forest model
        with open(os.path.join(PKL_DIR, 'sleep_rf_model.pkl'), 'rb') as f:
            model = pickle.load(f)
        print("✅ Random Forest model loaded")

        print(f"🔧 Model expects {model.n_features_in_} features")

        return {
            "gender": encoder_gender,
            "occupation": encoder_occupation,
            "bmi": encoder_bmi,
            "sleep_disorder": encoder_sleepdisorder,
            "model": model,
        }

    except Exception as e:
        print(f"❌ Error loading models: {e}")
        return None


# Load semua model saat startup
models = load_models()


@app.route("/")
def home():
    if models is None:
        return jsonify({"status": "error", "message": "Models not loaded"})

    return jsonify(
        {
            "status": "active",
            "service": "Sleep Disorder Prediction API",
            "models_loaded": True,
            "model_features": models["model"].n_features_in_ if models else 0,
        }
    )


@app.route("/api/predict", methods=["POST"])
def predict():
    if models is None:
        return jsonify({"error": "Models not loaded"}), 500

    try:
        data = request.json or {}
        print(f"📥 Received {len(data)} fields: {list(data.keys())}")

        # Ambil model dan encoder
        model = models["model"]
        encoder_gender = models["gender"]
        encoder_occupation = models["occupation"]
        encoder_bmi = models["bmi"]
        encoder_sleepdisorder = models["sleep_disorder"]

        print(f"🔧 Model expects: {model.n_features_in_} features")

        # Default untuk field yang mungkin kosong (hanya blood_pressure sekarang)
        if "blood_pressure" not in data:
            data["blood_pressure"] = 120
            print("➕ Added default blood_pressure: 120")

        # Encode categorical
        gender_enc = encoder_gender.transform([data["gender"]])[0]
        occupation_enc = encoder_occupation.transform([data["occupation"]])[0]
        bmi_enc = encoder_bmi.transform([data["bmi"]])[0]

        # SUSUN FEATURE SESUAI 12 VARIABEL YANG KAMU PAKAI DI LARAVEL
        # (predictor sebenarnya: 11 kolom numerik)
        features = [
            data["age"],             # 1. age
            gender_enc,              # 2. gender (encoded)
            occupation_enc,          # 3. occupation (encoded)
            data["sleep_duration"],  # 4. sleep_duration
            data["sleep_quality"],   # 5. sleep_quality
            data["physical_activity"],  # 6. physical_activity
            bmi_enc,                 # 7. bmi_category (encoded)
            data["heart_rate"],      # 8. heart_rate
            data["daily_steps"],     # 9. daily_steps
            data["stress_level"],    # 10. stress_level
            data["blood_pressure"],  # 11. blood_pressure (systolic, numeric)
        ]

        # Kalau jumlah fitur tidak sama dengan yang diharapkan model,
        # amankan dengan padding / trimming sederhana.
        if len(features) < model.n_features_in_:
            # Tambah 0 sampai panjangnya sama
            while len(features) < model.n_features_in_:
                features.append(0)
                print("➕ Added zero for missing feature")
        elif len(features) > model.n_features_in_:
            # Potong kalau kepanjangan
            features = features[: model.n_features_in_]
            print("✂ Trimmed features to match model.n_features_in_")

        print(
            f"✅ Prepared {len(features)} features (model needs {model.n_features_in_})"
        )

        # Prediksi kelas
        prediction = model.predict([features])
        result_label = encoder_sleepdisorder.inverse_transform(prediction)[0]

        # Hitung confidence jika model mendukung predict_proba
        confidence = None
        if hasattr(model, "predict_proba"):
            proba = model.predict_proba([features])[0]
            confidence = float(max(proba))

        response = {
            "success": True,
            "prediction": result_label,
            "features_used": len(features),
            "model_expected": model.n_features_in_,
        }

        if confidence is not None:
            response["confidence"] = confidence

        return jsonify(response)

    except Exception as e:
        import traceback

        print(f"❌ Prediction error: {e}")
        print(traceback.format_exc())
        return jsonify({"error": str(e), "details": "Check input format"}), 500


if __name__ == "__main__":
    app.run(debug=True, port=5000, host="0.0.0.0")
