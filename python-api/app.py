import os
import pickle
from flask import Flask, request, jsonify
from flask_cors import CORS

app = Flask(__name__)
CORS(app)

# Path ke model
BASE_DIR = os.path.dirname(os.path.abspath(__file__))
PKL_DIR = os.path.join(BASE_DIR, 'pkl_files')

# Load model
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
        
        # Load model
        with open(os.path.join(PKL_DIR, 'sleep_rf_model.pkl'), 'rb') as f:
            model = pickle.load(f)
        print("✅ Random Forest model loaded")
        
        # Cek jumlah features yang dibutuhkan model
        print(f"🔧 Model expects {model.n_features_in_} features")
        
        return {
            'gender': encoder_gender,
            'occupation': encoder_occupation,
            'bmi': encoder_bmi,
            'sleep_disorder': encoder_sleepdisorder,
            'model': model
        }
        
    except Exception as e:
        print(f"❌ Error loading models: {e}")
        return None

# Load semua model
models = load_models()

@app.route('/')
def home():
    if models is None:
        return jsonify({'status': 'error', 'message': 'Models not loaded'})
    
    return jsonify({
        'status': 'active',
        'service': 'Sleep Disorder Prediction API',
        'models_loaded': True,
        'model_features': models['model'].n_features_in_ if models else 0
    })

@app.route('/api/predict', methods=['POST'])
def predict():
    if models is None:
        return jsonify({'error': 'Models not loaded'}), 500
    
    try:
        data = request.json
        
        # Debug info
        print(f"📥 Received {len(data)} fields: {list(data.keys())}")
        
        # Get model and encoders
        model = models['model']
        encoder_gender = models['gender']
        encoder_occupation = models['occupation']
        encoder_bmi = models['bmi']
        encoder_sleepdisorder = models['sleep_disorder']
        
        print(f"🔧 Model expects: {model.n_features_in_} features")
        
        # Pastikan kita punya semua field yang dibutuhkan
        default_values = {
            'blood_pressure': 120,
            'exercise': 3,
            'caffeine_intake': 2,
            'alcohol_consumption': 1
        }
        
        for key, value in default_values.items():
            if key not in data:
                data[key] = value
                print(f"➕ Added default {key}: {value}")
        
        # Encode categorical data
        gender_enc = encoder_gender.transform([data['gender']])[0]
        occupation_enc = encoder_occupation.transform([data['occupation']])[0]
        bmi_enc = encoder_bmi.transform([data['bmi']])[0]
        
        # ⚠️ BUAT FEATURES SESUAI DENGAN YANG DIBUTUHKAN MODEL ⚠️
        # Start dengan 10 fitur dasar
        features = [
            data['age'],                    # 1. age
            gender_enc,                     # 2. gender
            occupation_enc,                 # 3. occupation
            data['sleep_duration'],         # 4. sleep_duration
            data['sleep_quality'],          # 5. sleep_quality
            data['physical_activity'],      # 6. physical_activity
            bmi_enc,                        # 7. bmi
            data['heart_rate'],             # 8. heart_rate
            data['daily_steps'],            # 9. daily_steps
            data['stress_level'],           # 10. stress_level
        ]
        
        # Tambah fitur tambahan jika model butuh lebih dari 10
        if model.n_features_in_ > 10:
            features.append(data.get('blood_pressure', 120))  # 11
        if model.n_features_in_ > 11:
            features.append(data.get('exercise', 3))  # 12
        if model.n_features_in_ > 12:
            features.append(data.get('caffeine_intake', 2))  # 13
        if model.n_features_in_ > 13:
            features.append(data.get('alcohol_consumption', 1))  # 14
        
        # Jika masih kurang, tambah zeros
        while len(features) < model.n_features_in_:
            features.append(0)
            print(f"➕ Added zero for missing feature")
        
        print(f"✅ Prepared {len(features)} features (model needs {model.n_features_in_})")
        
        # Predict
        prediction = model.predict([features])
        result = encoder_sleepdisorder.inverse_transform(prediction)[0]
        
        return jsonify({
            'success': True,
            'prediction': result,
            'features_used': len(features),
            'model_expected': model.n_features_in_
        })
        
    except Exception as e:
        import traceback
        print(f"❌ Prediction error: {e}")
        print(traceback.format_exc())
        return jsonify({'error': str(e), 'details': 'Check input format'}), 500

if __name__ == '__main__':
    app.run(debug=True, port=5000, host='0.0.0.0')