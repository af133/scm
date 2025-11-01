import os
import joblib
import numpy as np
import warnings

warnings.filterwarnings("ignore")

BASE_DIR = os.path.dirname(__file__)

# ===== Load model, encoder, scaler =====
model_file = os.path.join(BASE_DIR, "model_linear_regression.joblib")
encoder_file = os.path.join(BASE_DIR, "encoders_for_linear_model.joblib")
scaler_file = os.path.join(BASE_DIR, "scaler_for_linear_model.joblib")


model = joblib.load(model_file)
encoder = joblib.load(encoder_file)
scaler = joblib.load(scaler_file)

# ===== Semua fitur model =====
model_features = scaler.feature_names_in_

def safe_transform(le, val):
    """Transform dengan LabelEncoder, default 0 jika unseen."""
    try:
        if val in le.classes_:
            return le.transform([val])[0]
        else:
            return 0
    except Exception:
        return 0
