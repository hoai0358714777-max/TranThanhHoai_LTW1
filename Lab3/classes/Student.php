<?php
class Student
{
    public string $studentId;
    public string $fullName;
    public string $gender;
    public int $birthYear;
    public float $scoreHtml;
    public float $scoreCss;
    public float $scorePhp;
    public function __construct(
        string $studentId,
        string $fullName,
        string $gender,
        int $birthYear,
        float $scoreHtml,
        float $scoreCss,
        float $scorePhp
    )
    {
        $this->studentId=$studentId;
        $this->fullName=$fullName;
        $this->gender=$gender;
        $this->birthYear=$birthYear;
        $this->scoreHtml=$scoreHtml;
        $this->scoreCss=$scoreCss;
        $this->scorePhp=$scorePhp;
    }
    public function getTotalScore(): float{
        return $this->scoreHtml
            + $this->scoreCss
            + $this->scorePhp;
    }
    public function showInfo(): void
    {
        echo "
            <tr>
                <td>{$this->studentId}</td>
                <td>{$this->fullName}</td>
                <td>{$this->gender}</td>
                <td>{$this->birthYear}</td>
                <td>{$this->scoreHtml}</td>
                <td>{$this->scoreCss}</td>
                <td>{$this->scorePhp}</td>
                <td>{$this->getTotalScore()}</td>
                <td>{$this->getAge()}</td>
                <td>{$this->getRank()}</td>
                <td>{$this->getScholarship()}</td>
            </tr>
        ";
    }
    public function getAge(){
        return date("Y")
            - $this->birthYear;
    }
    public function getAverage(){
        return ($this->scoreHtml
            + $this->scoreCss
            + $this->scorePhp)/3;
    }
    public function getRank(){
        $average=$this->getAverage();
        if($average>=9.0){
            return "Xuất sắc";
        }elseif($average>=8.0){
            return "Giỏi";
        }elseif($average>=6.5){
            return"Khá";
        }elseif($average>=5.0){
            return"Trung bình";
        }elseif($average<5.0){
            return"Yếu";
        }
    }
    public function getScholarship(){
        if($this->getAverage()>=8.0)
            return TRUE;
        else
            FALSE;
    }
}
?>