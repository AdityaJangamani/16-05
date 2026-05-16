# Flask Server Startup Guide

The AI prediction system requires a Flask API server running on port 5000 to function properly.

## Quick Start

Choose one of these methods to start the Flask server:

### Method 1: Batch File (Easiest)
**For Windows Command Prompt:**
```
Double-click: start_flask_server.bat
```
Or from command prompt:
```
start_flask_server.bat
```

### Method 2: PowerShell Script
**For Windows PowerShell:**
```powershell
Set-ExecutionPolicy -ExecutionPolicy RemoteSigned -Scope CurrentUser
.\start_flask_server.ps1
```

### Method 3: Manual Terminal
```bash
cd c:\xampp\htdocs\4-5-2026\python
venv\Scripts\python.exe app.py
```

## What Happens When Running

✅ Flask starts on `http://127.0.0.1:5000`
✅ Machine learning models are loaded from `../models/`
✅ The server accepts predictions for:
   - Salary predictions
   - Attrition risk
   - Promotion probability
   - Performance scoring

## Keeping the Server Running

⚠️ **Important:** Keep the terminal window open while using predictions
- If you close the window, the server stops and predictions won't work
- To stop the server: Press `CTRL+C`

## Troubleshooting

**"Module not found" errors:**
```bash
pip install -r requirements.txt
```

**"Port 5000 already in use":**
```bash
netstat -ano | findstr :5000
taskkill /PID <PID> /F
```

**Models not loading:**
- Ensure models exist in `../models/` directory
- Run `train_from_db.py` if models are missing

## For Developers

The Flask app includes endpoints:
- `GET /` - Status check
- `POST /predict_salary` - Salary prediction
- `POST /predict_attrition` - Attrition risk scoring
- `POST /predict_promotion` - Promotion probability
- `POST /predict_intelligent` - Employee categorization
- `POST /predict_bonus` - Bonus calculation
- `POST /predict_deduction` - Deduction calculation
- `POST /analyze_productivity` - Productivity scoring

See `app.py` for request/response formats.
