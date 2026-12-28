 ###How to Run
Question 1: Encapsulation (Student Academic Record) 
cd q1-encapsulation 
php index.php 
cd ..

Output
QUESTION 1: STUDENT RECORD ENCAPSULATION TEST 
 Student Created: Ama Mensah (ID: 10987654)
  Adding valid scores  DCIT 201 (85.5): SUCCESS 
  DCIT 203 (72.0): SUCCESS 
  MATH 223 (64.0): SUCCESS 
  CBAS 210 (52.0): SUCCESS 
  
  Testing Rejections: 
  Score above 100 (105.0): REJECTED 
  Duplicate course (DCIT 201): REJECTED 
  Invalid course code format (dcit201): REJECTED
  Invalid course code format (DCIT201): REJECTED

  Course Count: 4 
  Average Score: 68.38

  Course Grades: 
  DCIT 201 (85.5): Grade A 
  DCIT 203 (72.0): Grade B 
  MATH 223 (64.0): Grade C 
  CBAS 210 (52.0): Grade D 
  Unadded Course (STAT 221): Grade N/A

  TESTING ENCAPSULATION &IMMUTABILITY (TRY/CATCH)
  Attempting to create StudentRecord with invalid 5-digit ID (12345)... 
  Caught Exception: Student ID must be exactly 8 digits. 
  Attempting to set an empty name... 
  Caught Exception: Name cannot be empty. 
  Attempting to modify public readonly $studentId... 
  Caught Error: Cannot modify readonly property StudentRecord::$studentId! 
  Attempting to access private property $scores directly... 
  Caught Error: Cannot access private property StudentRecord::$scores!

  private controls visibility and it restricts access so that the property can only be accessed or modified from within the declaring class (StudentRecord) . Outside code and subclasses cannot read or write to it directly whiles readonly controls immutability , it allows a property to be initialized once (usually inside the constructor) and prevents it from being modified or reassigned anywhere afterward .

 $studentId(public readonly): A student ID is a permanent identifier that does not change after record creation Making it publicallows external client code to read the ID directly without needing a getter method, while readonly guarantees that the ID can never be altered or corrupted after instantiation .
 $scores (private): The $scores array contains mutable academic data that must be strictly protected by business logic rules (such as validating 4-letter/3-digit course codes, enforcing 0–100 score ranges, and preventing duplicate entries) . If $scores were public, external code could bypass addScore() and insert invalid or duplicate scores directly into the array .

 i used ai tool to explain the causes of the red lines in my code and corrected them.###