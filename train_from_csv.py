import pandas as pd
import numpy as np
import os
import joblib
from sklearn.linear_model import LinearRegression, LogisticRegression
from sklearn.ensemble import RandomForestClassifier
from sklearn.tree import DecisionTreeClassifier
import argparse

def train_from_csv(csv_path):
    print(f"Loading data from {csv_path}...")
    try:
        df = pd.read_csv(csv_path)
    except FileNotFoundError:
        print(f"Error: Could not find the file '{csv_path}'")
        print("Please ensure the CSV file is in the correct directory.")
        return
        
    # Ensure models directory exists
    os.makedirs('../models', exist_ok=True)
    
    # Check if required feature columns exist
    required_features = ['Age', 'YearsAtCompany', 'BaseSalary', 'JobSatisfaction', 
                         'PerformanceRating', 'ProjectsCompleted', 'HoursWorkedPerWeek']
                         
    missing_features = [col for col in required_features if col not in df.columns]
    if missing_features:
        print(f"Error: Your CSV is missing required columns: {missing_features}")
        print("Please ensure your CSV has the exact column names above.")
        return
        
    X = df[required_features]
    
    # -------------------------------------------------------------
    # Target Handling: If your CSV already has the targets (TargetSalary, 
    # Attrition, Promotion, Category), we will use them. If not, we will 
    # generate them synthetically based on your real feature data.
    # -------------------------------------------------------------
    
    if 'TargetSalary' not in df.columns:
        print("TargetSalary not found in CSV. Generating synthetically...")
        df['TargetSalary'] = df['BaseSalary'] + df['YearsAtCompany'] * 1000 + df['PerformanceRating'] * 2000 + np.random.randint(-5000, 5000, len(df))
        
    if 'Attrition' not in df.columns:
        print("Attrition not found in CSV. Generating synthetically...")
        def calculate_attrition(row):
            score = (5 - row['JobSatisfaction']) * 0.4 + (row['HoursWorkedPerWeek'] - 40) * 0.05 - (row['BaseSalary'] - 60000) * 0.00001
            return 1 if score > np.random.uniform(1.0, 2.5) else 0
        df['Attrition'] = df.apply(calculate_attrition, axis=1)
        
    if 'Promotion' not in df.columns:
        print("Promotion not found in CSV. Generating synthetically...")
        def calculate_promotion(row):
            if row['PerformanceRating'] >= 4 and row['YearsAtCompany'] >= 2 and row['ProjectsCompleted'] >= 10:
                return 1 if np.random.random() > 0.2 else 0
            return 1 if np.random.random() > 0.9 else 0
        df['Promotion'] = df.apply(calculate_promotion, axis=1)
        
    if 'Category' not in df.columns:
        print("Category not found in CSV. Generating synthetically...")
        def calculate_category(row):
            if row['PerformanceRating'] >= 4 and row['ProjectsCompleted'] >= 15:
                return 2 # High Potential
            elif row['PerformanceRating'] <= 2 or row['ProjectsCompleted'] <= 5:
                return 0 # Underperformer
            return 1 # Steady
        df['Category'] = df.apply(calculate_category, axis=1)

    print("\nTraining Salary Prediction Model (Linear Regression)...")
    model_salary = LinearRegression()
    model_salary.fit(X, df['TargetSalary'])
    joblib.dump(model_salary, '../models/salary_model.pkl')

    print("Training Attrition Prediction Model (Logistic Regression)...")
    model_attrition = LogisticRegression(max_iter=1000)
    model_attrition.fit(X, df['Attrition'])
    joblib.dump(model_attrition, '../models/attrition_model.pkl')

    print("Training Promotion Prediction Model (Random Forest)...")
    model_promotion = RandomForestClassifier(n_estimators=100, random_state=42)
    model_promotion.fit(X, df['Promotion'])
    joblib.dump(model_promotion, '../models/promotion_model.pkl')

    print("Training Intelligent Employee Categorization Model (Decision Tree)...")
    model_category = DecisionTreeClassifier(random_state=42)
    model_category.fit(X, df['Category'])
    joblib.dump(model_category, '../models/category_model.pkl')

    print("\n✅ All models trained from CSV and saved to 'models/' directory successfully.")

if __name__ == '__main__':
    parser = argparse.ArgumentParser(description="Train ML models from a CSV file.")
    parser.add_argument("csv_file", type=str, help="Path to your CSV file")
    args = parser.parse_args()
    
    train_from_csv(args.csv_file)
