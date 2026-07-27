# AI Grammar Correction Tool – Project Report

## 1. Project Title
AI Grammar Correction Tool

## 2. Objective
To design a web-based grammar correction system that identifies common writing errors, provides corrected text, explains each change and stores correction history in a MySQL database.

## 3. Technologies
HTML, CSS, JavaScript, PHP and MySQL.

## 4. Working
1. The user enters text in the editor.
2. JavaScript sends the text to the PHP correction endpoint.
3. PHP retrieves active grammar rules from MySQL.
4. Rules are applied from longest phrase to shortest phrase.
5. Corrected text and explanations are returned as JSON.
6. The result is displayed in the browser.
7. The original and corrected text are saved in correction history.

## 5. Modules
- User interface module
- Text validation module
- Grammar correction engine
- Rule database
- Correction history
- Theme and responsive design

## 6. Database
The project automatically creates the `ai_grammar_tool` database.

### grammar_rules
Stores incorrect phrase, corrected phrase, explanation, category and active status.

### correction_history
Stores original text, corrected text, number of corrections and date.

## 7. Advantages
- No paid API
- No API key
- Local and private processing
- Easy to add new rules
- Responsive design
- Suitable for college demonstration

## 8. Limitation
The engine is rule-based and cannot understand every complex English sentence like a large language model.

## 9. Future Scope
- User login
- Admin panel for rules
- Additional languages
- Downloadable reports
- More advanced sentence analysis
