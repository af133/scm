from flask import Flask, request, jsonify
import numpy as np
import pandas as pd
from api_model import model, encoder, scaler, model_features, safe_transform

app = Flask(__name__)

@app.route("/predict", methods=["POST"])
def predict():
    try:
        data = request.json
        df = pd.DataFrame([data])

        # --- Encode kolom kategorikal ---
        for col, le in encoder.items():
            if col in df.columns:
                val = df[col].iloc[0]
                df[col] = [safe_transform(le, val)]

        # --- Pastikan urutan kolom sesuai scaler ---
        df = df.reindex(columns=model_features, fill_value=0)

        # --- Scaling data ---
        scaled_data = scaler.transform(df)

        # --- Prediksi ---
        y_pred_model = model.predict(scaled_data)
        y_pred_value = float(y_pred_model.flatten()[0])

        return jsonify({
            "input": data,
            "prediksi": round(y_pred_value, 2)
        })

    except Exception as e:
        return jsonify({"error": str(e)}), 400


if __name__ == "__main__":
    app.run(debug=True, port=8000)
