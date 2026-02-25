from __future__ import annotations

import json
import sys
from pathlib import Path

import joblib
import pandas as pd


def fail(message: str) -> None:
    print(json.dumps({"error": message}))
    raise SystemExit(1)


def main() -> None:
    raw = sys.stdin.read().strip()
    if not raw:
        fail("Missing JSON input.")

    try:
        payload = json.loads(raw)
    except json.JSONDecodeError as exc:
        fail(f"Invalid JSON input: {exc}")

    model_path = payload.get("model_path")
    if not model_path:
        fail("model_path is required.")

    model_file = Path(str(model_path))
    if not model_file.exists():
        fail(f"Model file not found: {model_file}")

    try:
        date = pd.to_datetime(payload["date"], errors="raise")
        temperature = float(payload["temperature_c"])
        humidity = float(payload["humidity_percent"])
        tds = float(payload["tds_ppm"])
        ph_level = float(payload["ph_level"])
    except Exception as exc:  # noqa: BLE001
        fail(f"Invalid input values: {exc}")

    model = joblib.load(model_file)

    row = pd.DataFrame(
        [
            {
                "Temperature (°C)": temperature,
                "Humidity (%)": humidity,
                "TDS Value (ppm)": tds,
                "pH Level": ph_level,
                "Month": int(date.month),
                "Day": int(date.day),
            }
        ]
    )

    prediction = float(model.predict(row)[0])

    print(
        json.dumps(
            {
                "prediction": prediction,
                "input": {
                    "date": str(payload["date"]),
                    "temperature_c": temperature,
                    "humidity_percent": humidity,
                    "tds_ppm": tds,
                    "ph_level": ph_level,
                    "month": int(date.month),
                    "day": int(date.day),
                },
            }
        )
    )


if __name__ == "__main__":
    main()
