
import re

input_file = '/Applications/XAMPP/xamppfiles/htdocs/Edu/edu_platform_cleaned.sql'
output_file = '/Applications/XAMPP/xamppfiles/htdocs/Edu/install/fresh_structure.sql'

# Tables that generally contain configuration or default values and should retain their data
tables_to_keep_data = [
    'certificate_settings',
    'certificate_signatures', # Default signatures? Maybe. Safe to keep if generic.
    'email_templates',
    'payment_methods',
    'plan_features',
    'subscription_features',
    'subscription_plans',
    'subscription_faqs',
    'system_settings',
    'cron_jobs' 
]

# Regex to match INSERT INTO `table_name`
insert_pattern = re.compile(r"INSERT INTO `(\w+)`")

print(f"Reading from {input_file}...")

with open(input_file, 'r', encoding='utf-8') as f_in, open(output_file, 'w', encoding='utf-8') as f_out:
    current_table = None
    skip_insert = False
    
    for line in f_in:
        # Check for INSERT statements
        match = insert_pattern.search(line)
        if match:
            table_name = match.group(1)
            if table_name not in tables_to_keep_data:
                # Skip this INSERT line and potentially subsequent continuation lines
                # But typically mysqldump puts one INSERT per line or one massive one.
                # If it's one massive one (values ...), we skip the whole statement.
                # If it spans lines, we need to handle that. 
                # Assuming standard mysqldump where INSERT is a full statement ending with ; 
                # BUT sometimes it splits VALUES.
                # However, looking at the previous view_file, they seem to be single lines or blocks ending with ;
                # Let's assume specific logic: if 'INSERT INTO' is found and not in keep list, we ignore the line.
                # What if the insert spans multiple lines?
                # Simple heuristic: if line starts with INSERT and valid table, keep. 
                # If line is part of a value block for a skipped table... this is tricky without state.
                # My view_file showed: INSERT INTO ... VALUES \n (1, ...), \n (2, ...); 
                # Actually, in the view_file, it looked like: INSERT INTO `audit_logs` (...) VALUES \n (1, ...), \n (2, ...);
                # So it DOES span multiple lines.
                
                # Logic:
                # 1. Found INSERT INTO `X`
                # 2. If X is bad, set skip_mode = True.
                # 3. If skip_mode is True, read until ';' is found at end of line.
                
                skip_insert = True
                if line.strip().endswith(';'):
                    skip_insert = False
                continue
        
        if skip_insert:
            if line.strip().endswith(';'):
                skip_insert = False
            continue

        f_out.write(line)

print(f"Clean database structure written to {output_file}")
