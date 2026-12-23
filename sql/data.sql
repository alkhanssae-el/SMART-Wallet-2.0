USE money_tracker;


INSERT INTO users (full_name, email, password)
VALUES
('Eve Brown', 'eve.brown@gmail.com', 'password.num.1'),
('Adam Smith', 'adam.smith@gmail.com', 'password.num.2');


INSERT INTO categories (name, description, user_id)
VALUES
('Food', 'Groceries and restaurants', NULL),
('Transport', 'Transportation expenses', NULL),
('Housing', 'Rent and household bills', NULL),
('Health', 'Medical expenses', NULL),
('Shopping', 'Clothes and personal purchases', NULL),
('Entertainment', 'Leisure and hobbies', NULL),
('Salary', 'Monthly salary and wages', NULL),
('Freelance', 'Freelance and extra income', NULL);