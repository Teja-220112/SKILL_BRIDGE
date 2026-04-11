<?php
echo "<h1>Variables & Variable Scope</h1>";

// Task A2: Datatypes to Use
$myString = "Hello, World!";
$myInteger = 42;
$myFloat = 3.14;
$myBoolean = true;
$myArray = array("Apple", "Banana", "Cherry");

echo "<h3>Datatypes:</h3>";
echo "String: " . $myString . "<br>";
echo "Integer: " . $myInteger . "<br>";
echo "Float: " . $myFloat . "<br>";
echo "Boolean: " . ($myBoolean ? "True" : "False") . "<br>";
echo "Array: " . $myArray[0] . ", " . $myArray[1] . ", " . $myArray[2] . "<br>";

// Task A3: Variable Scope
echo "<h3>1. Local Scope</h3>";
function testLocal() {
    $localVar = "I am a local variable";
    echo $localVar . " (Accessible only inside the function)<br>";
}
testLocal();

echo "<h3>2. Global Scope</h3>";
$globalVar = "I am a global variable";
function testGlobal() {
    global $globalVar;
    echo $globalVar . " (Accessed inside function using global keyword)<br>";
}
testGlobal();

echo "<h3>3. Static Scope</h3>";
function testStatic() {
    static $staticVar = 0;
    $staticVar++;
    echo "Static Variable Value: " . $staticVar . "<br>";
}
testStatic();
testStatic();
testStatic();

?>
