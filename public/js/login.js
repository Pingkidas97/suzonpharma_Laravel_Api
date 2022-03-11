
function chooseemployee(evt)
{
    button_area = evt.currentTarget;
    if((button_area.classList.contains('disabled')) && (!button_area.nextElementSibling.classList.contains('disabled'))){
        button_area.classList.remove('disabled');
        button_area.nextElementSibling.classList.add('disabled');
        document.getElementById("showEmail").innerText='Employee Id';
    }
}

function chooseadmin(evt)
{
    button_area = evt.currentTarget;
    if(button_area.classList.contains('disabled')){
        button_area.classList.remove('disabled');
        button_area.previousElementSibling.classList.add('disabled');
        document.getElementById("showEmail").innerText='Admin Id';
    }
}



function dashboardBody(body){

    document.getElementsByTagName("body")[0].innerHTML=body;
    initialiseCalender();
    initialiseMenubar();

}

function formload(evt){
    if(evt.target.status == 200){
        response = JSON.parse(evt.target.response)
        token =response.token;
        console.log(response);
        const myHeaders = new Headers();
        myHeaders.append('Authorization','Bearer ' + token);

        fetch(response.url, {
        headers: myHeaders
        })
        .then(function(response) {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.text();
            })
        .then(dashboardBody);
    }else if(evt.target.status == 422){
        console.log(JSON.parse(evt.target.response));
        let errors = JSON.parse(evt.target.response).errors;
        for(error in errors){
            let element = document.querySelector("*[name="+error+"]");
            showError(element, errors[error]);
            console.log(element);
        }
    }
}


function login(evt){
    document.querySelectorAll('.error').forEach((ele,i,arr)=>{
        ele.remove();
    });
    let url = document.querySelector(".grid-item:not(.disabled)").dataset.url
    let formData=new FormData(loginForm);
    let xhr=new XMLHttpRequest();
    xhr.addEventListener('load',formload);
    xhr.open("post", url);
    xhr.setRequestHeader("X-Requested-With", "XMLHttpRequest");
    xhr.send(formData);
}





initialise = ()=>{
        document.querySelector('#employee').addEventListener('click',chooseemployee);
        document.querySelector('#admin').addEventListener('click',chooseadmin);
        document.querySelector('#loginBtn').addEventListener('click',login);
    };


window.addEventListener("load", initialise());
