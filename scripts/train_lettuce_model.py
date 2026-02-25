from __future__ import annotations

import json
from pathlib import Path

import joblib
import pandas as pd
from sklearn.metrics import mean_absolute_error, mean_squared_error, r2_score
from sklearn.model_selection import train_test_split
from sklearn.svm import SVR


def project_root() -> Path:
    return Path(__file__).resolve().parents[1]


def read_csv_with_fallback(path: Path) -> pd.DataFrame:
    encodings = ["utf-8", "ISO-8859-1", "latin1", "cp1252"]
    last_error: Exception | None = None

    for encoding in encodings:
        try:
            return pd.read_csv(path, encoding=encoding)
        except UnicodeDecodeError as exc:
            last_error = exc
            continue

    raise RuntimeError(f"Unable to read CSV with supported encodings: {path}") from last_error


def prepare_training_data(dataset_path: Path) -> tuple[pd.DataFrame, pd.Series]:
    df = read_csv_with_fallback(dataset_path)

    df["Date"] = pd.to_datetime(df["Date"], errors="coerce")
    df = df.dropna(subset=["Date"])

    numeric_columns = [
        "Temperature (°C)",
        "Humidity (%)",
        "TDS Value (ppm)",
        "pH Level",
        "Growth Days",
    ]

    for col in numeric_columns:
        df[col] = pd.to_numeric(df[col], errors="coerce")

    df = df.dropna(subset=numeric_columns)

    df["Month"] = df["Date"].dt.month
    df["Day"] = df["Date"].dt.day

    feature_columns = [
        "Temperature (°C)",
        "Humidity (%)",
        "TDS Value (ppm)",
        "pH Level",
        "Month",
        "Day",
    ]

    x = df[feature_columns]
    y = df["Growth Days"]
    return x, y


def prepare_unseen_data(unseen_path: Path) -> tuple[pd.DataFrame, pd.DataFrame]:
    df = read_csv_with_fallback(unseen_path)
    df["Date"] = pd.to_datetime(df["Date"], errors="coerce")
    df = df.dropna(subset=["Date"])

    numeric_columns = [
        "Temperature (°C)",
        "Humidity (%)",
        "TDS Value (ppm)",
        "pH Level",
    ]

    for col in numeric_columns:
        df[col] = pd.to_numeric(df[col], errors="coerce")

    df = df.dropna(subset=numeric_columns)
    df["Month"] = df["Date"].dt.month
    df["Day"] = df["Date"].dt.day

    feature_columns = [
        "Temperature (°C)",
        "Humidity (%)",
        "TDS Value (ppm)",
        "pH Level",
        "Month",
        "Day",
    ]

    return df, df[feature_columns]


def main() -> None:
    root = project_root()
    datasets_dir = root / "storage" / "app" / "ml" / "datasets"
    models_dir = root / "storage" / "app" / "ml" / "models"
    models_dir.mkdir(parents=True, exist_ok=True)

    dataset_path = datasets_dir / "lettuce_dataset.csv"
    unseen_path = datasets_dir / "unseen_data.csv"
    model_path = models_dir / "lettuce_svr_model.pkl"
    metrics_path = models_dir / "lettuce_svr_metrics.json"
    predictions_path = datasets_dir / "unseen_predictions.csv"

    if not dataset_path.exists():
        raise FileNotFoundError(f"Training dataset not found: {dataset_path}")
    if not unseen_path.exists():
        raise FileNotFoundError(f"Unseen dataset not found: {unseen_path}")

    x, y = prepare_training_data(dataset_path)

    x_train, x_test, y_train, y_test = train_test_split(
        x, y, test_size=0.3, random_state=42
    )

    model = SVR(kernel="linear")
    model.fit(x_train, y_train)

    y_pred = model.predict(x_test)

    metrics = {
        "r2": float(r2_score(y_test, y_pred)),
        "mse": float(mean_squared_error(y_test, y_pred)),
        "rmse": float(mean_squared_error(y_test, y_pred) ** 0.5),
        "mae": float(mean_absolute_error(y_test, y_pred)),
        "train_rows": int(len(x_train)),
        "test_rows": int(len(x_test)),
        "total_rows": int(len(x)),
        "features": [
            "Temperature (°C)",
            "Humidity (%)",
            "TDS Value (ppm)",
            "pH Level",
            "Month",
            "Day",
        ],
        "target": "Growth Days",
    }

    joblib.dump(model, model_path)
    metrics_path.write_text(json.dumps(metrics, indent=2), encoding="utf-8")

    unseen_df, x_unseen = prepare_unseen_data(unseen_path)
    unseen_df["Predicted_Growth_Days"] = model.predict(x_unseen)
    unseen_df.to_csv(predictions_path, index=False)

    print("Training complete")
    print(f"Model: {model_path}")
    print(f"Metrics: {metrics_path}")
    print(f"Predictions: {predictions_path}")
    print(f"R2: {metrics['r2']:.4f}")
    print(f"RMSE: {metrics['rmse']:.4f}")


if __name__ == "__main__":
    main()
