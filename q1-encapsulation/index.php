<?php
declare(strict_types=1);
/*Gyewohene Kristo-Fa Osei
22459795
Q1(Encapsulation-Driver Program) */

require_once __DIR__ . '/StudentRecord.php';

echo "QUESTION 1: STUDENT RECORD ENCAPSULATION TEST \n\n";

$student = new StudentRecord("10987654", "Ama Mensah");
echo "Student Created: " . $student->getName() . " (ID: " . $student->studentId . ") \n\n";

echo "Adding valid scores"; 
echo "DCIT 201 (85.5): " . ($student->addScore("DCIT 201", 85.5) ? "SUCCESS" : "FAILED") . "\n";
echo "DCIT 203 (72.0): " . ($student->addScore("DCIT 203", 72.0) ? "SUCCESS" : "FAILED") . "\n"; 
echo "MATH 223 (64.0): " . ($student->addScore("MATH 223", 64.0) ? "SUCCESS" : "FAILED") . "\n"; 
echo "CBAS 210 (52.0): " . ($student->addScore("CBAS 210", 52.0) ? "SUCCESS" : "FAILED") . "\n\n";

echo "Testing Rejections:\\n"; 
echo "Score above 100 (105.0): " . ($student->addScore("DCIT 205", 105.0) ? "ALLOWED" : "REJECTED") . "\n"; 
echo "Duplicate course (DCIT 201): " . ($student->addScore("DCIT 201", 90.0) ? "ALLOWED" : "REJECTED") . "\n"; 
echo "Invalid course code format (dcit201): " . ($student->addScore("dcit201", 80.0) ? "ALLOWED" : "REJECTED") . "\n"; 
echo "Invalid course code format (DCIT201): " . ($student->addScore("DCIT201", 80.0) ? "ALLOWED" : "REJECTED") . "\n\n"; 

echo "Course Count: " . $student->getCourseCount() . "\n"; 
echo "Average Score: " . $student->getAverage() . "\n\n"; 

echo "Course Grades:\n"; 
echo "DCIT 201 (85.5): Grade " . $student->getGrade("DCIT 201") . "\n"; 
echo "DCIT 203 (72.0): Grade " . $student->getGrade("DCIT 203") . "\n"; 
echo "MATH 223 (64.0): Grade " . $student->getGrade("MATH 223") . "\n"; 
echo "CBAS 210 (52.0): Grade" . $student->getGrade("CBAS 210") . "\n"; 
echo "Unadded Course (STAT 221): Grade " . $student->getGrade("STAT 221") . "\n\n"; 

echo " TESTING ENCAPSULATION & IMMUTABILITY (TRY/CATCH) \n"; 

try { 
    echo "Attempting to create StudentRecord with invalid 5-digit ID (12345)...\n"; 
    $badStudent = new StudentRecord("12345", "Kofi Osei"); 
} catch (InvalidArgumentException $e) { 
    echo "Caught Exception: " . $e->getMessage() . "\\n"; 
    } 
try { 
    echo "Attempting to set an empty name...\n"; 
    $student->setName(" "); 
} catch (InvalidArgumentException $e) { 
    echo "Caught Exception: " . $e->getMessage() . "\n"; 
}

try { echo "Attempting to modify public readonly \$studentId...\n"; 
      $student->studentId = "87654321";
} catch (Error $e) { 
    echo"Caught Error: Cannot modify readonly property StudentRecord::\$studentId!\n"; 
} 

try { 
    echo "Attempting to access private property \$scores directly...\n"; 
    $scores = $student->scores;
} catch (Error $e) { 
    echo "Caught Error: Cannot access private property StudentRecord::\$scores!\n"; 
} 