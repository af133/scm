import requests

url = "http://pesonahacker123.pythonanywhere.com/predict"

data = {
    "Produk": "Bolu tape kecil",
    "Harga": 25000,
    "Hari": "Sabtu",
    "Bulan": "November",
    "Event_Hari_Besar": "0",
    "Promo": "tidak ada",
    "Total_Pendapatan_PO": 250000,
    "Tahun": 2025,
    "WeekOfYear": 4,
    "DayOfMonth": 1,
    "Lag_1": 0,
    "Lag_3": 0,
    "Lag_7": 0,
    "Lag_14": 0,
    "RollingMean_7": 1.0,
    "RollingStd_7": 0.0,
    "RollingMean_14": 0.0,
    "RollingStd_14": 0.0
}

response = requests.post(url, json=data)
print(response.json())
