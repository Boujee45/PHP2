const name = document.getElementById('studName');
const marks = document.getElementById('marks');
const btn = document.getElementById('cal-btn');
const result = document.getElementById('result');
let grade;
btn.addEventListener("click",function(){

    if(parseInt(marks.value) >= 80 && parseInt(marks.value) <= 100)
    {
        grade = 'A';
    }else if(parseInt(marks.value) >= 60)
    {
        grade = 'B';
    }else if(parseInt(marks.value) >= 40){
        grade = 'C';
    }
    else{
        grade = 'Fail';
    }

    //Display the result
    result.innerHTML = `<strong>Student :${name.value}</strong> <br> 
    <strong>Scored : ${parseInt(marks.value)} </strong><br>
     <strong>Received grade ${grade}</strong>`;
})