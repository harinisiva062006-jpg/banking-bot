<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

// Get the input data
$input = json_decode(file_get_contents("php://input"), true);
$userMessage = isset($input["message"]) ? strtolower(trim($input["message"])) : "";

// Default response
$response = "I'm sorry, I didn't understand that. How can I assist you with your banking needs?";

// Simple AI logic for banking queries
if (strpos($userMessage, "hello") !== false || strpos($userMessage, "hi") !== false || strpos($userMessage, "hey") !== false) {
    $response = "Hello! How can I assist you today?";
} elseif (empty($userMessage)) {
    $response = "Hello! I'm Sia, your Finora Bank AI assistant. How can I help you today?";
} elseif (strpos($userMessage, "balance") !== false) {
    $response = "Sure! Please enter your account number.";
} elseif (preg_match("/^[0-9]{5,}$/", $userMessage)) {
    // Assuming 5+ digit account number like 54321
    $response = "Your balance is ₹18,750";
} elseif (strpos($userMessage, "loan") !== false) {
    if (strpos($userMessage, "personal") !== false) {
        $response = "💳 Personal Loan – 10.5% p.a. Quick approval for personal expenses.";
    } elseif (strpos($userMessage, "home") !== false) {
        $response = "🏠 Home Loan – 8.5% p.a. Flexible tenure up to 30 years for your dream home.";
    } elseif (strpos($userMessage, "education") !== false) {
        $response = "🎓 Education Loan – 9.2% p.a. Covers tuition, books, and living expenses for higher studies.";
    } else {
        $response = "Finora Bank offers:\n🏠 Home Loan – 8.5% p.a.\n🎓 Education Loan – 9.2% p.a.\n💳 Personal Loan – 10.5% p.a.\nWould you like to know eligibility or apply now?";
    }
} elseif (strpos($userMessage, "eligibility") !== false) {
    $response = "You need:\nAge 21–60 years\nMinimum monthly income ₹20,000\nValid ID proof and PAN";
} elseif (strpos($userMessage, "branch timing") !== false || strpos($userMessage, "timing") !== false) {
    $response = "Our branches are open from 9 AM to 4 PM, Monday–Friday. Saturday: 9 AM to 1 PM (half day). Sunday: Closed.";
} elseif (strpos($userMessage, "how to open") !== false || strpos($userMessage, "open account") !== false) {
    $response = "To open an account at Finora Bank, visit our website, download our app, or come to any branch. You'll need ID proof, address proof, and a passport-sized photo. Would you like step-by-step guidance?";
} elseif (strpos($userMessage, "transfer") !== false || strpos($userMessage, "send money") !== false) {
    $response = "You can transfer money through our online banking portal or mobile app. For large transfers, please visit a branch or contact our support team.";
} elseif (strpos($userMessage, "interest rate") !== false || strpos($userMessage, "rates") !== false) {
    $response = "Our current savings account interest rate is 3.5% p.a., and loan rates start from 8.5% p.a. Rates may vary based on your credit profile. Would you like more details?";
} elseif (strpos($userMessage, "nearby atm") !== false) {
    $response = "Please enter your city to find nearby Finora ATMs.";
} elseif (strtolower($userMessage) == "coimbatore") {
    $response = "Finora ATMs in Coimbatore: RS Puram Main Road, Gandhipuram Central, Peelamedu Junction, and Town Hall Area.";
} elseif (strtolower($userMessage) == "chennai") {
    $response = "Finora ATMs in Chennai: T. Nagar Main Street, Anna Nagar Roundana, Adyar Beach Road, and Marina Beach Entrance.";
} elseif (strtolower($userMessage) == "erode") {
    $response = "Finora ATMs in Erode: Brough Road, Perundurai Road, and Mettur Road Junction.";
} elseif (strtolower($userMessage) == "salem") {
    $response = "Finora ATMs in Salem: Omalur Main Road, Junction Road, and Shevapet Market Area.";
} elseif (strtolower($userMessage) == "namakkal") {
    $response = "Finora ATMs in Namakkal: Trichy Main Road, Rasipuram Road, and Bus Stand Area.";
} elseif (strpos($userMessage, "atm") !== false || strpos($userMessage, "withdraw") !== false) {
    $response = "You can withdraw cash from any Finora Bank ATM or partner ATMs. Check our app for the nearest ATM locations.";
} elseif (strpos($userMessage, "contact") !== false || strpos($userMessage, "support") !== false) {
    $response = "You can reach our customer support at 1-800-FINORA or email support@finorabank.com. We're here to help 24/7!";
} elseif (strpos($userMessage, "who are you") !== false) {
    $response = "I'm Sia — your AI banking assistant, created by Finora Bank. 🤖";
} elseif (strpos($userMessage, "what can you do") !== false || strpos($userMessage, "menu") !== false || strpos($userMessage, "help") !== false) {
    $response = "Here's what I can help you with:\n1️⃣ Check Balance\n2️⃣ Loan Info\n3️⃣ Branch Timings\n4️⃣ Nearby ATM\n5️⃣ Contact Support\n6️⃣ About Finora Bank\n\nJust type the number or describe what you need!";
} elseif (strpos($userMessage, "can i trust you") !== false) {
    $response = "Of course! Finora Bank follows strict data privacy standards. 🔒";
} elseif (strpos($userMessage, "tell me a joke") !== false) {
    $response = "Haha! Okay — Why did the banker switch careers? Because he lost interest! 😄";
} elseif (strpos($userMessage, "are you human") !== false) {
    $response = "Not yet! I'm a smart AI trained to make your banking easier.";
} elseif (strpos($userMessage, "what is your full form") !== false) {
    $response = "SIA stands for Smart Intelligent Assistant.";
} elseif (strpos($userMessage, "thank") !== false || strpos($userMessage, "thanks") !== false) {
    $response = "You're always welcome! 💙 Anything else I can do for you?";
} elseif (strpos($userMessage, "bye") !== false || strpos($userMessage, "goodbye") !== false || strpos($userMessage, "exit") !== false) {
    $response = "Goodbye! 👋 Thank you for banking with Finora. Have a great day!";
} elseif (strpos($userMessage, "services") !== false) {
    $response = "Finora Bank offers a wide range of services including savings accounts, current accounts, loans, investments, and 24/7 customer support. What specific service would you like to know more about?";
} elseif (strpos($userMessage, "security") !== false || strpos($userMessage, "safe") !== false) {
    $response = "Security is our top priority at Finora Bank. We use advanced encryption, multi-factor authentication, and regular security audits to protect your information.";
}

// Return the response
echo json_encode(["reply" => $response]);
?>
