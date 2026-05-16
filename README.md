# AI-Driven Intelligent Employee Remuneration & Attrition Prediction System

A complete full-stack project building a unified HR administration dashboard powered by open-source Python machine learning models (scikit-learn). 
It features prediction hubs for salary recommendation, attrition probability, promotional readiness, and productivity scoring.

## Tech Stack
- **Frontend:** HTML5, Vanilla CSS3 (Custom Glassmorphism Dark Mode)
- **Backend:** PHP 8+
- **AI/ML Engine:** Python 3.x, Flask, scikit-learn
- **Database:** MySQL
- **Server:** XAMPP (Localhost)

## Features Included
- ✅ Employee Attrition Prediction (Logistic Regression)
- ✅ Salary Prediction (Linear Regression)
- ✅ Employee Promotion Prediction (Random Forest)
- ✅ Productivity Analysis (Performance Score Model)
- ✅ Employee Management CRUD
- ✅ Automatically generated AI Reports and matrices
- ✅ Beautiful Analytics UI dashboard 

## Installation & Setup Instructions

### 0. Clone the Repository
```bash
gh repo clone AdityaJangamani/4-5-2026
cd 4-5-2026
```

### 1. Database Setup
1. Start **XAMPP** (Apache & MySQL).
2. Open phpMyAdmin (`http://localhost/phpmyadmin`).
3. Create a database manually or simply import the `database/schema.sql` file.
   *Note: Finding `schema.sql` in the `database/` folder and importing it will automatically create the `hr_ai_system` and its tables, plus default admin login.*

### 2. Python AI Engine Setup
1. Open a terminal and navigate to the project's `python/` folder:
   ```bash
   cd path/to/project/python
   ```
2. Create and activate a virtual environment (optional but recommended):
   ```bash
   python -m venv venv
   source venv/Scripts/activate # On Windows: venv\Scripts\activate
   ```
3. Install required open source libraries:
   ```bash
   pip install -r requirements.txt
   ```
4. Generate the synthetic HR dataset and train the Machine Learning Models:
   ```bash
   python train_models.py
   ```
   *This command will create the models in the `models/` directory.*

5. Alternatively, train models using live database data:
   ```bash
   python extract_training_data.py
   python train_models_from_db.py
   ```

6. Start the Flask API:
   ```bash
   python app.py
   ```
   *The Flask API is now running locally on `http://localhost:5000` waiting for PHP requests.*

### 3. Run the Web Application
1. Place the entire project folder inside XAMPP's `htdocs/` folder (e.g., `C:/xampp/htdocs/hr-ai-system`).
2. Open your web browser.
3. Access the dashboard from: `http://localhost/hr-ai-system/`

### 4. Admin Credentials
- **Username:** `admin`
- **Password:** `admin123`

## 🤖 ML Models Overview

### 1. Salary Prediction
- **Algorithm:** Linear Regression
- **Purpose:** Predict future salary based on experience, performance, and skills
- **Features:** Age, Years at Company, Current Salary, Performance Rating, Projects Completed, Work Hours
- **Output:** Predicted annual salary

### 2. Attrition Risk
- **Algorithm:** Logistic Regression
- **Purpose:** Identify employees likely to leave the company
- **Features:** Job Satisfaction, Work Hours, Salary, Tenure, Performance
- **Output:** Attrition probability (0-100%)

### 3. Promotion Probability
- **Algorithm:** Random Forest Classifier
- **Purpose:** Determine promotion readiness and eligibility
- **Features:** Performance Rating, Projects Completed, Manager Rating, Job Satisfaction
- **Output:** Promotion probability (0-100%)

### 4. Employee Categorization
- **Algorithm:** Decision Tree
- **Purpose:** Classify employees into career categories
- **Categories:** High Potential, Steady Performer, Underperformer
- **Output:** Employee category classification

## 📊 Database Schema for ML Training

### ML-Ready Tables
```sql
employees        -- Employee master data with ML fields (age, job_satisfaction, years_at_company)
salary          -- Salary history and components
performance     -- Performance ratings, productivity scores, projects completed
attendance      -- Attendance records
predictions     -- ML model outputs and predictions
training_data_log -- Tracks model training history
```

### Key ML Columns
```
employees:
  - age
  - years_at_company
  - job_satisfaction (1-5)
  - has_left (boolean flag for attrition training)

performance:
  - manager_rating (0-5)
  - projects_completed
  - productivity_score (0-100)
  - hours_worked_per_week

salary:
  - base_salary
  - bonus
  - deductions
```

## 🔌 ML API Endpoints

### Predict Salary
```bash
POST http://localhost:5000/predict_salary
Content-Type: application/json

{
  "Age": 35,
  "YearsAtCompany": 5,
  "BaseSalary": 60000,
  "JobSatisfaction": 4,
  "PerformanceRating": 4,
  "ProjectsCompleted": 12,
  "HoursWorkedPerWeek": 45
}

Response:
{
  "predicted_salary": 75432.50
}
```

### Predict Attrition Risk
```bash
POST http://localhost:5000/predict_attrition

Response:
{
  "attrition_risk": 25.5
}
```

### Predict Promotion Probability
```bash
POST http://localhost:5000/predict_promotion

Response:
{
  "promotion_probability": 72.8
}
```

### Predict Employee Category
```bash
POST http://localhost:5000/predict_intelligent

Response:
{
  "category": "High Potential"
}
```

### Analyze Productivity
```bash
POST http://localhost:5000/analyze_productivity

Response:
{
  "productivity_score": 82.5
}
```

## 🔄 ML Training Workflow

### Option 1: Synthetic Data (Fast - for testing)
```bash
cd python
python train_models.py
# Generates 1000 synthetic records and trains models instantly
# Creates: models/*.pkl files
```

### Option 2: Live Database Data (Recommended for production)
```bash
cd python

# Train models using real employee data directly from MySQL
python train_from_db.py
# Uses actual employee records for accurate predictions
# Creates: models/*.pkl
```

### Training Requirements
- ⚠️ **Minimum 10 employee records** required
- Recommended: **100+ records** for better model accuracy
- Data should include: Performance ratings, salary history, attendance

### Output Files
```
models/
├── salary_model.pkl           # Salary prediction model
├── attrition_model.pkl        # Attrition risk model
├── promotion_model.pkl        # Promotion prediction model
└── category_model.pkl         # Employee categorization model
```

## 📈 Training Report Logging

When using the real database option, model performance metrics are logged directly to the `training_data_log` table in the MySQL database instead of a JSON file.

## 🛠️ Configuration

### Database Connection
Edit `python/train_from_db.py`:
```python
DB_CONFIG = {
    "host":     "localhost",
    "user":     "root",
    "password": "",          # change if your MySQL has a password
    "database": "hr_ai_system",
}
```

### Flask API Settings
Edit `python/app.py`:
```python
if __name__ == '__main__':
    app.run(debug=True, port=5000)  # Change port if needed
```

## 📁 Project Structure
```
├── database/
│   └── schema.sql              # Enhanced schema with ML fields
├── python/
│   ├── app.py                  # Flask API server
│   ├── train_models.py         # Synthetic data training
│   ├── train_from_db.py        # Real database training
│   ├── migrate_db.py           # Database migration utilities
│   ├── test_models.py          # Model testing utilities
│   └── requirements.txt        # Python dependencies
├── models/
│   ├── salary_model.pkl
│   ├── attrition_model.pkl
│   ├── promotion_model.pkl
│   └── category_model.pkl
└── README.md
```

## 🐛 Troubleshooting

### Flask API Won't Start
```bash
# Check if port 5000 is in use
lsof -i :5000

# Kill existing process
kill -9 <PID>

# Try different port
python app.py --port 5001
```

### Database Connection Error
```bash
# Verify MySQL is running
# Check credentials in connection code
mysql -u root -p -e "SHOW DATABASES;"
```

### Verify Models
```bash
cd models
python3 << 'EOF'
import pickle
models = {}
for name in ['attrition', 'salary', 'promotion', 'category']:
    try:
        with open(f'{name}_model.pkl', 'rb') as f:
            models[name] = pickle.load(f)
            print(f"✓ {name}_model loaded")
    except Exception as e:
        print(f"✗ {name}_model error: {e}")
EOF
```

### Models Not Found
```bash
# Retrain models
cd python
python train_models.py  # or train_from_db.py
```

### Import Error for Packages
```bash
# Reinstall dependencies
pip install -r requirements.txt --upgrade
```

## 🚀 Next Steps

1. ✅ Set up database with schema.sql
2. ✅ Add employee data to system
3. ✅ Train ML models (synthetic or real data)
4. ✅ Start Flask API
5. ✅ Access dashboard and view predictions
6. ✅ Use reports for HR decision-making

## 📝 License

MIT License - Feel free to use for educational/commercial purposes

## 👨‍💻 Support

For issues:
1. Check the Troubleshooting section above
2. Review the `training_data_log` table in MySQL for model metrics
3. Verify database schema matches schema.sql
4. Ensure Python packages installed: `pip list`

Enjoy using the AI Predictive Model Dashboard! 🎯
