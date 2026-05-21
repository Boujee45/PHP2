function validateForm()
{
    const regNo = document.getElementById("regNo").value;
    const password = document.getElementById("password").value;
    //check if fields are empty
    if(regNo === '' || password === '')
    {
        alert('please fill in all fields.');
        return false;//prevent form submission
    }
    //proceed login process
    processLogin(regNo,password);
    return false; //prevent actual form submission
}
//process login details
function processLogin(regNo, password)
{
    const validRegNo = 'std123';//expected reg Number
    const validpassword = 'pass123';//expected password
    //check credentials
    if(regNo === validRegNo && password === validpassword)
    {
        alert('Login Successfull! Welcome!');
    }else{
        alert('Login Failed');
    }
}