<?php
declare(strict_types=1);
/*Gyewohene Kristo-Fa Osei
22459795
Q1(Encapsulation-StudentRecord) */
class StudentRecord 
{ 
    private array $scores = [];
    
    public function __construct( 
        public readonly string $studentId, 
        private string $name
     ) { 
        if (!preg_match('/^\d{8}$/', $studentId)) { 
            throw new InvalidArgumentException("Student ID must be exactly 8 digits.");
        } 
        $this->setName($name); 
    } 
    
    public function setName(string $name): void 
    { 
        $trimmed = trim($name); 
        if ($trimmed === '') { 
            throw new InvalidArgumentException("Name cannot be empty."); 
        } 
        $this->name = $trimmed; 
    } 
    public function getName(): string 
    { 
        return $this->name; 
    } 
    
    public function addScore(string $courseCode, float $score): bool 
    {
    
         if (!preg_match('/^[A-Z]{4} \d{3}$/', $courseCode)) { 
            return false; 
            } 
            
        if ($score < 0.0 || $score > 100.0) { 
            return false; 
        }  
        if (array_key_exists($courseCode, $this->scores)) { 
            return false; 
        } 
        
        $this->scores[$courseCode] = $score; 
        return true; 
    } 
    public function getScore(string $courseCode): ?float 
    { 
        return $this->scores[$courseCode] ?? null; 
    } 
    
    public function getCourseCount(): int 
    { 
        return count($this->scores); 
    } 
    
    public function getAverage(): float 
    { 
        if (empty($this->scores)) { 
            return 0.0; 
        }
        
        $sum = array_sum($this->scores); 
        return round($sum / count($this->scores), 2); 
    } 
    
    public function getGrade(string $courseCode): string 
    { 
        if (!array_key_exists($courseCode, $this->scores)) { 
            return "N/A"; 
        } 
        
        $score = $this->scores[$courseCode]; 
        
        return match (true) { 
            $score >= 80.0 && $score <= 100.0 => 'A', 
            $score >= 75.0 && $score <= 79.99 => 'B+', 
            $score >= 70.0 && $score <= 74.99 => 'B', 
            $score >= 65.0 && $score <= 69.99 => 'C+', 
            $score >= 60.0 && $score <= 64.99 => 'C', 
            $score >= 55.0 && $score <= 59.99 => 'D+', 
            $score >= 50.0 && $score <= 54.99 => 'D', 
            $score >= 45.0 && $score <= 49.99 => 'E', 
            $score >= 0.0 && $score <= 44.99 => 'F', 
            default => 'N/A', 
        }; 
    } 
}
