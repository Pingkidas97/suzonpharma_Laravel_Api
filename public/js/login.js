
function chooseemployee(evt)
{
    button_area = evt.currentTarget;
    if((button_area.classList.contains('disabled')) && (!button_area.nextElementSibling.classList.contains('disabled'))){
        button_area.classList.remove('disabled');
        button_area.nextElementSibling.classList.add('disabled');
        document.getElementById("showEmail").innerText='Employee Id';
        document.getElementById("email").value='';
        document.getElementById("password").value='';
        document.querySelectorAll('.error').forEach((ele,i,arr)=>{
            ele.remove();
        });
        // document.getElementById("loginBtn").dataset.url=button_area.dataset.url;
        if(document.getElementById("loginBtn").innerText=='SEND MAIL')
        {
            document.getElementById("loginBtn").dataset.url=button_area.dataset.fpurl;
        }
        else{
            document.getElementById("loginBtn").dataset.url=button_area.dataset.url;
        }
        document.getElementById("psw").dataset.url=button_area.dataset.fpurl;
        document.getElementById("psw").dataset.loginurl=button_area.dataset.url;
    }
}

function chooseadmin(evt)
{
    button_area = evt.currentTarget;
    if(button_area.classList.contains('disabled')){
        button_area.classList.remove('disabled');
        button_area.previousElementSibling.classList.add('disabled');
        document.getElementById("showEmail").innerText='Admin Id';
        document.getElementById("email").value='';
        document.getElementById("password").value='';
        document.querySelectorAll('.error').forEach((ele,i,arr)=>{
            ele.remove();
        });
        // console.log(document.getElementById("loginBtn").innerText);
        if(document.getElementById("loginBtn").innerText=='SEND MAIL')
        {
            document.getElementById("loginBtn").dataset.url=button_area.dataset.fpurl;
        }
        else{
            document.getElementById("loginBtn").dataset.url=button_area.dataset.url;
        }
        document.getElementById("psw").dataset.url=button_area.dataset.fpurl;
        document.getElementById("psw").dataset.loginurl=button_area.dataset.url;
    }
}



function dashboardBody(body){

    document.getElementsByTagName("body")[0].innerHTML=body;
    initialiseCalender();
    initialiseMenubar();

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
        // document.querySelector('#loginBtn').addEventListener('click',callForStoreForm);
        document.querySelector("#loginBtn").addEventListener('click',function(evt){
            callForStoreForm(evt.currentTarget);
        });
        document.querySelectorAll("#email,#password").forEach((ele,i,arr)=>{
            ele.addEventListener("keypress", evt=>{
                if (evt.key=== 'Enter')
                {
                    document.getElementById("loginBtn").click();
                    // callForStoreForm(evt.currentTarget);
                }
            });
        });
    };


// window.addEventListener("load", initialise());

function loginContainer(mainContent)
{
    var LoginContrainer=createHtmlElement({tag:"section",id:"LoginContrainer"});
        var login_form=createHtmlElement({tag:"section",className:"login_form",});
        LoginContrainer.appendChild(login_form);

        var form_section=createHtmlElement({tag:"div",className:"form_section"});

            var login_logo=createHtmlElement({tag:"img",src:"image/suzan_pharma_logo.svg",className:"login_logo"});
            login_logo.alt="Suzan Pharma";
            form_section.appendChild(login_logo);

            var form_border=createHtmlElement({tag:"section",className:"form_border"});
                var logingridcontainer=createHtmlElement({tag:"div",className:"login-grid-container"});
                    var employee=createHtmlElement({tag:"div",id:"employee",className:"grid-item",innerText:"Employee"});
                    employee.dataset.url=mainContent.employeeUrl;
                    employee.dataset.fpurl=mainContent.employeeFPUrl;
                    logingridcontainer.appendChild(employee);

                    var admin=createHtmlElement({tag:"div",id:"admin",className:"grid-item disabled",innerText:"Admin"});
                    admin.dataset.url=mainContent.adminUrl;
                    admin.dataset.fpurl=mainContent.adminFPUrl;
                    logingridcontainer.appendChild(admin);
                form_border.appendChild(logingridcontainer);

                var loginForm=createHtmlElement({tag:"form",id:"loginForm"});

                    var showEmail=createHtmlElement({tag:"label",for:"email",id:"showEmail",innerText:"Employee Id"});
                    loginForm.appendChild(showEmail);

                    var email=createHtmlElement({tag:"input",type:"email",id:"email",name:"email",value:""});
                    loginForm.appendChild(email);

                    var showpassword=createHtmlElement({tag:"label",for:"password",innerText:"Password" , id:"passwordLevel"});
                    loginForm.appendChild(showpassword);

                    var password=createHtmlElement({tag:"input",type:"password",id:"password",name:"password",value:""});
                    loginForm.appendChild(password);

                    var loginBtn=createHtmlElement({tag:"button",type:"button",id:"loginBtn",innerText:"Login"});
                    loginBtn.dataset.url=mainContent.employeeUrl;
                    // loginBtn.dataset.csrf = mainContent.csrf;
                    loginForm.appendChild(loginBtn);

                    var psw=createHtmlElement({tag:"span",id:'psw',className:"psw",innerText:"Forgot password?"});
                     psw.dataset.loginurl=mainContent.employeeUrl;
                    // psw.addEventListener("click", showForgotPasswordFormData);

                    psw.dataset.url=mainContent.employeeFPUrl;
                    psw.dataset.csrf=mainContent.csrf;
                    psw.addEventListener("click", (evt)=>{
                        showForgotPasswordFormData({
                            url:evt.currentTarget.dataset.url,
                            loginurl:evt.currentTarget.dataset.loginurl,
                            csrf:evt.currentTarget.dataset.csrf});
                            initialise();
                    });

                loginForm.appendChild(psw);
            form_border.appendChild(loginForm);
        form_section.appendChild(form_border);
    LoginContrainer.appendChild(form_section);
    let body = createHtmlElement({tag:"body"});
    body.appendChild(LoginContrainer);
    document.querySelector('body').replaceWith(body);
}
function showForgotPasswordFormData(mainContent)
{
    document.getElementById('loginForm').innerHTML='';
    var loginForm= document.getElementById('loginForm');
    var showEmail=createHtmlElement({tag:"label",for:"email",id:"showEmail",innerText:"Employee Id"});
    loginForm.appendChild(showEmail);

    var email=createHtmlElement({tag:"input",type:"email",id:"email",name:"email",value:""});
    loginForm.appendChild(email);

    var loginBtn=createHtmlElement({tag:"button",type:"button",id:"loginBtn",innerText:"Send Mail"});
        loginBtn.dataset.url=mainContent.url;
        // loginBtn.dataset.csrf = mainContent.csrf;
        loginForm.appendChild(loginBtn);

        var psw=createHtmlElement({tag:"span",id:'psw',className:"psw",innerText:"Back To Login"});
        psw.dataset.url=mainContent.loginurl;
        // psw.addEventListener("click", showForgotPasswordFormData);

        psw.dataset.employeeFPUrl=mainContent.url;
        psw.dataset.csrf=mainContent.csrf;
        psw.addEventListener("click", (evt)=>{
            showLoginFormData({
                employeeUrl:evt.currentTarget.dataset.url,
                employeeFPUrl:evt.currentTarget.dataset.employeeFPUrl,
                csrf:evt.currentTarget.dataset.csrf});
                initialise();
        });

    loginForm.appendChild(psw);
}
function showLoginFormData(mainContent)
{
    document.getElementById('loginForm').innerHTML='';
    var loginForm= document.getElementById('loginForm');
    var showEmail=createHtmlElement({tag:"label",for:"email",id:"showEmail",innerText:"Employee Id"});
    loginForm.appendChild(showEmail);

    var email=createHtmlElement({tag:"input",type:"email",id:"email",name:"email",value:""});
    loginForm.appendChild(email);

    var showpassword=createHtmlElement({tag:"label",for:"password",innerText:"Password" , id:"passwordLevel"});
    loginForm.appendChild(showpassword);

    var password=createHtmlElement({tag:"input",type:"password",id:"password",name:"password",value:""});
    loginForm.appendChild(password);

    var loginBtn=createHtmlElement({tag:"button",type:"button",id:"loginBtn",innerText:"Login"});
    loginBtn.dataset.url=mainContent.employeeUrl;
    // loginBtn.dataset.csrf = mainContent.csrf;
    loginForm.appendChild(loginBtn);

    var psw=createHtmlElement({tag:"span",id:'psw',className:"psw",innerText:"Forgot password?"});
        psw.dataset.loginurl=mainContent.employeeUrl;
    // psw.addEventListener("click", showForgotPasswordFormData);

    psw.dataset.url=mainContent.employeeFPUrl;
    psw.dataset.csrf=mainContent.csrf;
    psw.addEventListener("click", (evt)=>{
        showForgotPasswordFormData({
            url:evt.currentTarget.dataset.url,
            csrf:evt.currentTarget.dataset.csrf});
            initialise();
    });

loginForm.appendChild(psw);
}
