// var token='';
// document.cookie =token;
var csrf='';
var report_data_url='';
let showError = (element, error)=>{
    document.querySelectorAll('.error').forEach((ele,i,arr)=>{
        ele.remove();
    });
    let span = document.createElement("SPAN");
    span.className = "error";
    span.innerText = error;
    element.insertAdjacentElement("afterend", span);
};
function successAlert(mainContent)
{
    message=mainContent.message
    var div =createHtmlElement({tag:"div",id:"PopUpAlert"});
    var PopUpAlertMessage =createHtmlElement({tag:"div",id:"PopUpAlertMessage"});

    var img =createHtmlElement({tag:"img",src:'image/success.svg',style:'width:4em;margin-bottom: 30px;',className:'alertImg'});
    PopUpAlertMessage.appendChild(img);

    var h3 =createHtmlElement({tag:"p",innerText:message});
    PopUpAlertMessage.appendChild(h3);

    var button =createHtmlElement({tag:"button",type:'button',id:'PopUpAlertButton',innerText:'Ok',});
    if(mainContent.logoutUrl!=undefined)
    {
        button.dataset.url=mainContent.logoutUrl;
        button.innerText='Logout';
        button.id='PopUpAlertButtonLogout';
        button.addEventListener("click", callForLogout);
        setTimeout(()=>{button.click();}, 2000);
    }
    if(mainContent.type=='forgotPassword')
    {
        button.innerText='Back To Login';
        button.id='PopUpAlertButtonLogin';
        button.addEventListener("click", (evt)=>{
            document.querySelectorAll("#PopUpAlert").forEach((ele,i,arr)=>{
                ele.remove();
            });
            document.getElementById('psw').click();
        });
    }
    PopUpAlertMessage.appendChild(button);

    div.appendChild(PopUpAlertMessage);
    document.getElementsByTagName("body")[0].appendChild(div);


}
function formload(evt){
    document.getElementById("Loader").remove();
    if(evt.target.status == 200){
        response = JSON.parse(evt.target.response);
        if(response.token!=undefined){
             window.sessionStorage.setItem("api-token", response.token);
        }

        window.sessionStorage.setItem("url", response.url);
        window.sessionStorage.setItem("sidebarUrl", response.sidebarUrl);
        location.reload();
        // let element = createHtmlElement({tag:"a"});
        // element.dataset.url = response.sidebarUrl;
        // CallForshowTable(element);
    }else if(evt.target.status == 422){
        let errors = JSON.parse(evt.target.response).errors;
        for(error in errors){
            let element = document.querySelector("*[name="+error+"]");
            showError(element, errors[error]);
        }
    }
    else if(evt.target.status == 201){
        displayMainSection(JSON.parse(evt.target.response));
    }
    else if(evt.target.status == 401){
        window.sessionStorage.removeItem("api-token");
        callCommonUrl();
    }
    else if(evt.target.status == 210){
        // window.sessionStorage.removeItem("api-token");
        // window.sessionStorage.removeItem("url");
        window.sessionStorage.clear();
        window.location.reload();
    }
}

function createTableBody(tabledata)
{
    var tr = createHtmlElement({tag:"tr"});
    // for (let index = 0; index < tabledata.length; index++) {
    //      if(tabledata[index].nodeName!=undefined)
    //     {
    //         var td = createHtmlElement({tag:"td",appendChild:tabledata[index]});
    //     tr.appendChild(td);
    //     }
    //     else
    //     {
    //         var td = createHtmlElement({tag:"td",innerHTML:  tabledata[index]});
    //         tr.appendChild(td);
    //     }
    // }
    for (const key in tabledata) {
        if (Object.hasOwnProperty.call(tabledata, key)) {
            const data = tabledata[key];
            let span=createHtmlElement({tag:"span",innerHTML:key+' : ',className:'responsive_table_heading'});
            let td = createHtmlElement({tag:"td",appendChild:span });
            span.after(data);
            // if(data.nodeName!=undefined)
            //     {
            //        td.appendChild();
            //     }
            //     else
            //     {
            //         var td = createHtmlElement({tag:"td",innerHTML:  tabledata[index]});
            //     }
                // createHtmlElement({tag:"span",innerHTML:key});
                tr.appendChild(td);
        }
    }
    return tr;
}

function createTableHeader(tabledata)
{
    var tr = createHtmlElement({tag:"tr"});
    for (let index = 0; index < tabledata.length; index++) {

        // var th = createHtmlElement({tag:"th",innerText:  tabledata[index]});
        // tr.appendChild(th);


        if(tabledata[index].nodeName!=undefined)
        {
            var th = createHtmlElement({tag:"th",appendChild:tabledata[index]});
        tr.appendChild(th);
        }
        else
        {
            var th = createHtmlElement({tag:"th",innerText:  tabledata[index]});
            tr.appendChild(th);
        }
    }
    // tr.appendChild(th);
    return tr;
}

function createHtmlElement(data)
{
   var htmlTag= document.createElement(data.tag);
   htmlTag.className=(data.className!= undefined) ? data.className : '';
   htmlTag.id=(data.id!= undefined) ? data.id : '';
   htmlTag.htmlFor=(data.for!= undefined) ? data.for : '';
   htmlTag.innerText=(data.innerText!= undefined) ? data.innerText : '';
   (data.innerHTML != undefined)? htmlTag.innerHTML = data.innerHTML:"";
   (data.appendChild!= undefined) ? htmlTag.appendChild(data.appendChild) : '';
   htmlTag.value=(data.value!= undefined) ? data.value : '';
   htmlTag.type=(data.type!= undefined) ? data.type : '';
   htmlTag.src=(data.src!= undefined) ? data.src : '';
   htmlTag.style=(data.style!= undefined) ? data.style : '';
   htmlTag.name=(data.name!= undefined) ? data.name : '';
   htmlTag.readOnly=(data.readOnly!= undefined) ? data.readOnly : '';
   if(data.disabled != undefined && data.disabled == "true"){
       htmlTag.disabled='disabled';
   }
   htmlTag.placeholder=(data.placeholder!= undefined) ? data.placeholder : '';
   data.selected != undefined?htmlTag.selected="selected":"";
   return htmlTag;
}
function createFieldSet(data){
    let fieldset=createHtmlElement({tag:"fieldset", className:'fieldset',id:data.fieldsetId==undefined?"":data.fieldsetId});
    var label = createHtmlElement({tag:"label",for:data.id,innerText:data.innerText});
    var field =createHtmlElement({tag:data.tag, className: data.className,id:data.id,name:data.name,type:data.type,value:data.value,readOnly:data.readOnly,disabled:data.disabled,list:data.list});
    if(data.list!=undefined)
    {   if(data.innerText=='Manager')
        {
            var option =createHtmlElement({tag:"option",value:'',innerText:'No Manager Selected',readOnly:'true'});
            field.appendChild(option);
        }
        for (const key in data.list) {
            if (Object.hasOwnProperty.call(data.list, key)) {
                object=data.list;
                const element = object[key];
                let optionData = {tag:"option",value:object[key].id,innerText:object[key].name};
                if(object[key].id == data.value){
                    optionData.selected = "1";
                }
                var option =createHtmlElement(optionData);
                if(object[key].url !== undefined){
                    option.dataset.url = object[key].url;
                }
                if(object[key].editUrl !== undefined){
                    option.dataset.url = object[key].editUrl;
                }
                field.appendChild(option);

            }
        }
    }

    fieldset.appendChild(label);
    fieldset.appendChild(field);
    return fieldset;
}
function closePopUpForm()
{

    document.querySelectorAll("#PopUpForm,#PopUpClose,#PopUpAlertButton,#PopUpFormhalfplan,#PopUpButtonSlot").forEach((ele,i,arr)=>{
        ele.addEventListener('click',function(evt){
            if(evt.target === ele){
                document.querySelectorAll("#PopUpForm").forEach((ele,i,arr)=>{
                    ele.remove();
                });
                document.querySelectorAll("#PopUpFormhalfplan").forEach((ele,i,arr)=>{
                    ele.remove();
                });
                document.querySelectorAll("#PopUpAlert").forEach((ele,i,arr)=>{
                    ele.remove();
                });
                if(window.sessionStorage.getItem("api-token")!=undefined){
                    let element = createHtmlElement({tag:"a"});
                    element.dataset.url = window.sessionStorage.getItem("url");
                    CallForshowTable(element);
                }

            }

        });
    });




}
function callForStoreForm(element)
{
    let storeDataForm = document.querySelector("#PopUpForm form, #loginForm");
    let formData=new FormData(storeDataForm);
    var object = {};
    let arr = [];
    formData.forEach(function(value, key){
        const searchTerm = ']';
        // console.log(key, value);
       if(key.indexOf(searchTerm,-1)==-1)       {
        object[key] = value;
       }else {
           keyName = key.substring(0, key.indexOf("["));
           let keyIndex = key.substring(key.indexOf("[")+1, key.indexOf("]"));
        //    arr[key][]=value;
            if(key.indexOf("]") === key.lastIndexOf("]")){
                if(object[keyName] == undefined){
                    object[keyName] = [];
                }
                object[keyName][keyIndex] = value;
                // console.log("keyIndex : "+keyIndex)
            }else{
                if(object[keyName] == undefined){
                    object[keyName] = [];
                }
                if(object[keyName][keyIndex] == undefined){
                    object[keyName][keyIndex] = [];
                }
                let innerIndex = key.substring(key.lastIndexOf("[")+1, key.lastIndexOf("]"));
                object[keyName][keyIndex][innerIndex] = value;
                // console.log("keyIndex : "+keyIndex+"\tInnerIndex : "+innerIndex);
            }
        // object[key][] = value;
       }

    });
    var json = JSON.stringify(object);
    let xhr=new XMLHttpRequest();
    xhr.addEventListener('load',formload);
    xhr.open("post", element.dataset.url);
    xhr.setRequestHeader("X-Requested-With", "XMLHttpRequest");
    if(window.sessionStorage.getItem("api-token") != undefined){
        xhr.setRequestHeader("Authorization","Bearer " + window.sessionStorage.getItem("api-token"));
    }
    xhr.setRequestHeader("Content-Type","application/json");
    xhr.setRequestHeader("X-CSRF-TOKEN", window.sessionStorage.getItem("csrf"));
    xhr.send(json);
    loader();
}
function storePopUpForm()
{
    document.querySelectorAll(".PopUpButton").forEach((ele, i,arr)=>{
        ele.addEventListener('click',(evt)=>{
            // let url = evt.currentTarget.dataset.url;
            callForStoreForm(evt.currentTarget);
        });
    });
}
function displayMainSection(mainContent){
    // console.log(mainContent);
    if(mainContent.csrf != undefined){
        window.sessionStorage.setItem("csrf", mainContent.csrf);
    }
    if(mainContent.previousurl!=undefined){
        window.sessionStorage.setItem("url", mainContent.previousurl);
    }

    switch(mainContent.type){
        case 'doctorList':
            showDoctorTable(mainContent);
            addEventTotoggle_button();
            editForm();
            initialiseTableSearchBox();
            selectSidebar(document.querySelector("#Doctor"));
            break;
        case 'employeeList':
            showEmployeeTable(mainContent);
            addEventTotoggle_button();
            editForm();
            initialiseTableSearchBox();
            selectSidebar(document.querySelector("#Employee"));
            break;

        case 'employeeteamList':
            showEmployeeTeamTable(mainContent);
            addEventTotoggle_button();
            editForm();
            initialiseTableSearchBox();
            selectSidebar(document.querySelector("#Team"));
            break;
        case 'adminuserlist':
            showUserTable(mainContent);
            addEventTotoggle_button();
            editForm();
            initialiseTableSearchBox();
            selectSidebar(document.querySelector("#AdminUser"));
        case 'chemistList':
            showChemistTable(mainContent);
            addEventTotoggle_button();
            editForm();
            initialiseTableSearchBox();
            selectSidebar(document.querySelector("#Chemist"));
            break;
        case 'allowenceList':
            showAllowenceTable(mainContent);
            addEventTotoggle_button();
            editForm();
            initialiseTableSearchBox();
            selectSidebar(document.querySelector("#SetAllowances"));
            break;
        case 'permissionList':
            showPermissionTable(mainContent);
            addEventTotoggle_button();
            editForm();
            initialiseTableSearchBox();
            selectSidebar(document.querySelector("#Permission"));
            break;
        case 'holidayList':
            showHolidayTable(mainContent);
            addEventTotoggle_button();
            editForm();
            initialiseTableSearchBox();
            selectSidebar(document.querySelector("#Holiday"));
            break;
        case 'medicineList':
            showMedicineTable(mainContent);
            addEventTotoggle_button();
            editForm();
            initialiseTableSearchBox();
            selectSidebar(document.querySelector("#Holiday"));
            break;
        case 'cipList':
            showCipTable(mainContent);
            addEventTotoggle_button();
            editForm();
            initialiseTableSearchBox();
            selectSidebar(document.querySelector("#Cip"));
            break;
        case 'adminLocationList':
            showAdminLocationTable(mainContent);
            addEventTotoggle_button();
            editForm();
            initialiseTableSearchBox();
            selectSidebar(document.querySelector("#Location"));
            break;
        case 'locationList':
            showLocationTable(mainContent);
            initialiseTableSearchBox();
            selectSidebar(document.querySelector("#Location"));
            break;
        case 'reportList':
            showReportTable(mainContent);
            selectSidebar(document.querySelector("#ViewReport"));
            editForm();
            break;
        case 'planList':
            showPlanTable(mainContent);
            selectSidebar(document.querySelector("#ViewPlan"));
            editForm();
            break;
        case 'employeeroleList':
            showEmployeeroleTable(mainContent);
            addEventTotoggle_button();
            editForm();
            initialiseTableSearchBox();
            selectSidebar(document.querySelector("#employeeRole"));
            break;
        case 'adminroleList':
            showRoleTable(mainContent);
            addEventTotoggle_button();
            editForm();
            initialiseTableSearchBox();
            selectSidebar(document.querySelector("#AdminRole"));
            break;
        case 'workList':
            showWorkTable(mainContent);
            addEventTotoggle_button();
            editForm();
            initialiseTableSearchBox();
            selectSidebar(document.querySelector("#WorkType"));
            break;
        case 'deesignationList':
            showDeesignationTable(mainContent);
            addEventTotoggle_button();
            editForm();
            initialiseTableSearchBox();
            selectSidebar(document.querySelector("#Designation"));
            break;
        case 'doctor':
            showDoctorFormData(mainContent);
            closePopUpForm();
            storePopUpForm();
            selectSidebar(document.querySelector("#Doctor"));
            break;
        case 'employee':
            showEmployeeFormData(mainContent);
            closePopUpForm();
            storePopUpForm();
            selectSidebar(document.querySelector("#Employee"));
            break;
        case 'adminuser':
            showUserFormData(mainContent);
            closePopUpForm();
            storePopUpForm();
            selectSidebar(document.querySelector("#AdminUser"));
            break;
        case 'myProfile':
            showMyProfile(mainContent);
            closePopUpForm();
            storePopUpForm();
            selectSidebar(document.querySelector("#userSection"));
            break;
        case "teamMember":
            showMyProfile(mainContent);
            closePopUpForm();
            selectSidebar(document.querySelector("#Team"));
            break;
        case 'employeerole':
            showEmployeeroleFormData(mainContent);
            closePopUpForm();
            storePopUpForm();
            selectSidebar(document.querySelector("#EmployeeRole"));
            break;
        case 'adminrole':
            showRoleFormData(mainContent);
            closePopUpForm();
            storePopUpForm();
            selectSidebar(document.querySelector("#AdminRole"));
            break;
        case 'sfc':
            showSfcFormData(mainContent);
            closePopUpForm();
            storePopUpForm();
            selectSidebar(document.querySelector("#Sfc"));
            break;
        case 'sfcs':
            showSfcTable(mainContent);
            addEventTotoggle_button();
            editForm();
            initialiseTableSearchBox();
            selectSidebar(document.querySelector("#Sfc"));
            break;
        case 'allowence':
            showAllowenceFormData(mainContent);
            closePopUpForm();
            storePopUpForm();
            selectSidebar(document.querySelector("#SetAllowances"));
            break;
        case 'deesignation':
            showDesignationFormData(mainContent);
            closePopUpForm();
            storePopUpForm();
            selectSidebar(document.querySelector("#Designation"));
            break;
        case 'Holiday':
            showHolidayFormData(mainContent);
            closePopUpForm();
            storePopUpForm();
            selectSidebar(document.querySelector("#Holiday"));
            break;
        case 'medicine':
            showMedicineFormData(mainContent);
            closePopUpForm();
            storePopUpForm();
            selectSidebar(document.querySelector("#Medicine"));
            break;
        case 'work':
            showWorkFormData(mainContent);
            closePopUpForm();
            storePopUpForm();
            selectSidebar(document.querySelector("#WorkType"));
            break;
        case 'cip':
            showCipFormData(mainContent);
            closePopUpForm();
            storePopUpForm();
            selectSidebar(document.querySelector("#Cip"));
            break;
        case 'location':
            showLocationFormData(mainContent);
            // initializeTypeChange();
            closePopUpForm();
            storePopUpForm();
            selectSidebar(document.querySelector("#Location"));
            break;
        case 'chemist':
            showChemistFormData(mainContent);
            initializeAmountTypeChange();
            closePopUpForm();
            storePopUpForm();
            selectSidebar(document.querySelector("#Chemist"));
            break;
        case 'Permission':
            showPermissionFormData(mainContent);
            closePopUpForm();
            storePopUpForm();
            selectSidebar(document.querySelector("#Permission"));
            break;
        case "sidebar":
            sidebarContainer(mainContent);
            let element = createHtmlElement({tag:"a"});
            element.dataset.url = window.sessionStorage.getItem("url");
            CallForshowTable(element);
            break;
        case "dashboard":
            dashboardContent(mainContent);
            // initialiseHideShow();
            initialiseCalender(mainContent);
            initializeCalenderevent(mainContent);
            selectSidebar(document.querySelector("#Dashboard"));
            // dashboardBody(mainContent.dashboard);
            break;
        case "reportCalender":
            reportContent(mainContent);
            initialiseCalender(mainContent);
            initializeCalenderevent(mainContent);
            editForm();
            selectSidebar(document.querySelector("#Report"));
            break;
        case "plan":
            planContent(mainContent);
            initialiseCalender(mainContent);
            initializeCalenderevent(mainContent);
            editForm();
            selectSidebar(document.querySelector("#Plan"));
            break;
        case "reportDateForm":
            showReportFormData(mainContent);
            closePopUpForm();
            if(!mainContent.disabled || mainContent.view=='admin')    {
                storePopUpForm();
            }
            fieldDetailsContentReport(mainContent);
            initialiseHideShow();
            changeWorkTableContent();
            if(mainContent.plans!=undefined)
            {
                if(mainContent.plans.field==10)
                {
                    initialiseSelectField(mainContent);
                }
            }

            initializeWorkTypeChange();
            selectSidebar(document.querySelector("#Report"));
            break;
        case "planDateForm":
            showPlanFormData(mainContent);
            closePopUpForm();
            if(!mainContent.disabled || mainContent.view=='admin')    {
                storePopUpForm();
            }
            fieldDetailsContent(mainContent);
            initialiseHideShow();
            if(mainContent.plans.field==10)
            {
                initialiseSelectField(mainContent);
            }

            initializeWorkTypeChange();
            selectSidebar(document.querySelector("#Plan"));
            break;
        case "fieldDetails":
            fieldDetailsContent(mainContent);
            initialiseHideShow();
            break;
        case "reportfieldDetails":
            fieldDetailsContentReport(mainContent);
            initialiseHideShow();
            changeWorkTableContent();
            break;
        case "admin_dashboard":
            admindashboard(mainContent);
            selectSidebar(document.querySelector("#AdminDashboard"));
            break;
        case "login":
            loginContainer(mainContent);
            initialise();
            break;
        case "locationDoctorPopup":
            locationDoctorPopupForm(mainContent);
            break;
        case "locationDoctor":
            locationDoctorData(mainContent)
            break;
        case "locationCipPopup":
            locationCipPopupForm(mainContent);
            break;
        case "locationParents":
            updateparent(mainContent);
            break;
        case "deesignationValuation":
            changeLocationForEmployee(mainContent);
            break;
        case "eachEmployeeLocationList":
            eachEmployeeLocationList(mainContent);
            break;
        case "showDistance":
            showDistance(mainContent);
            break;
    }
    if(mainContent.type!="login" && mainContent.type!='forgotPassword')
    {
        initialiseMenubar();
    }

    if(mainContent.message != undefined){
        successAlert(mainContent);
        closePopUpForm();
    }
}

function CallForshowTable(element)
{
    const myHeaders = new Headers();
    myHeaders.append('Content-Type', 'application/json');
    myHeaders.append('Authorization','Bearer ' + window.sessionStorage.getItem("api-token"));
    myHeaders.append("X-Requested-With", "XMLHttpRequest");
    // alert(element.dataset.url);
    // alert(window.sessionStorage.getItem("api-token"));
    fetch(element.dataset.url,{headers: myHeaders}).then((response)=> {
        document.getElementById("Loader").remove();
        if (!response.ok) {

            if(response.status == 401){
                window.sessionStorage.removeItem("api-token");
                callCommonUrl();
            }
            else{
                throw new Error(`HTTP error! status: ${response.status}`);
            }
        }
        // window.sessionStorage.setItem("url", element.dataset.url);
       return response.json();
    })
    .then(displayMainSection);

    loader();
}

function changeSidebar(evt)
{

    let ele = evt.currentTarget;
    window.sessionStorage.setItem("url", ele.dataset.url);
    // selectSidebar(ele);
    // sidebarContent.className='active';
    // let url = ele.dataset.url;
    CallForshowTable(ele);
    // alert(token);
    // document.cookie=token;
    // alert(document.cookie );
}

function changeSidebarSub(evt)
{
    let ele = evt.currentTarget;
    CallForshowTable(ele);
}
selectSidebar = ele =>{
    document.querySelectorAll(".sidebar_item.active").forEach((ele,i,arr)=>{
        ele.classList.remove("active");
    });
    ele.classList.add('active');
};

function callForLogout(element)
{
    let xhr=new XMLHttpRequest();
    xhr.addEventListener('load',formload);
    xhr.open("post", element.currentTarget.dataset.url);
    xhr.setRequestHeader("X-Requested-With", "XMLHttpRequest");
    xhr.setRequestHeader("Authorization","Bearer " + window.sessionStorage.getItem("api-token"));
    // xhr.setRequestHeader("Content-Type","application/json");
    xhr.setRequestHeader("X-CSRF-TOKEN",window.sessionStorage.getItem("csrf"));
    xhr.send();
    loader();
}

initialiseTableSearchBox =()=>{
    document.getElementById("tableSearchBox").focus();
    document.querySelector('#tableSearchButton').addEventListener('click',evt=>{
        searchData(document.getElementById("tableSearchBox"));
        // value=element.value;
        // element.dataset.url = element.dataset.url + "?search="+element.value;
        // CallForshowTable(element);
    });
    document.getElementById("tableSearchBox").addEventListener("keypress", evt=>{
        if (evt.key=== 'Enter')
        {
           searchData(evt.currentTarget);
       }

    });
}
searchData = element =>{
    let ele = document.createElement("span");
    ele.dataset.url = element.dataset.url + "?search="+element.value;
    CallForshowTable(ele);
};
initialiseMenubar =()=>{
        document.querySelectorAll('.sidebar_item, .adminDeshboardgrid').forEach((ele,i,arr)=>{
        ele.addEventListener('click',changeSidebar);
    });
        document.querySelectorAll('.sidebar_item_sub').forEach((ele,i,arr)=>{
        ele.addEventListener('click',changeSidebarSub);
    });
    document.querySelector('#logout').addEventListener('click',callForLogout);
    document.querySelectorAll('.tableSelectBox').forEach((ele,i,arr)=>{
        ele.addEventListener('change',callForReportUrl);
    });
}

cretePagination = response =>{
    if(response.pagination==undefined){
        return createHtmlElement({tag:"span"});
    }
    let paginationSection = createHtmlElement({tag:"section",id:"Pagination"});
    let a = createHtmlElement({tag:"a",className:"pagination_button"});
    a.innerText = "First";
    if(response.pagination.firstPage != undefined){
        a.dataset.url = response.pagination.firstPage.url;
        a.addEventListener("click", paginationClicked)
        a.classList.add("clickable");
    }
    paginationSection.appendChild(a);


    a = createHtmlElement({tag:"a",className:"responsive_pegination"});
    a.innerText = "<<";
    if(response.pagination.firstPage != undefined){
        a.dataset.url = response.pagination.firstPage.url;
        a.addEventListener("click", paginationClicked)
        a.classList.add("clickable");
    }
    paginationSection.appendChild(a);


    a = createHtmlElement({tag:"a",className:"pagination_button"});
    a.innerText = "Previous";
    if( response.pagination.previousPage !== undefined){
        a.dataset.url = response.pagination.previousPage.url;
        a.addEventListener("click", paginationClicked)
        a.classList.add("clickable");
    }
    paginationSection.appendChild(a);

    a = createHtmlElement({tag:"a",className:"responsive_pegination"});
    a.innerText = "<";
    if( response.pagination.previousPage !== undefined){
        a.dataset.url = response.pagination.previousPage.url;
        a.addEventListener("click", paginationClicked)
        a.classList.add("clickable");
    }
    paginationSection.appendChild(a);

    a = createHtmlElement({tag:"a",className:"pagination_button"});
    a.innerText = "Page "+response.pagination.currentPage.page+" of "+response.pagination.currentPage.last;
    paginationSection.appendChild(a);
    a = createHtmlElement({tag:"a",className:"pagination_button"});
    a.innerText = "Next";
    if(response.pagination.nextPage !== undefined){
        a.dataset.url = response.pagination.nextPage.url;
        a.addEventListener("click", paginationClicked)
        a.classList.add("clickable");
    }
    paginationSection.appendChild(a);


    a = createHtmlElement({tag:"a",className:"responsive_pegination"});
    a.innerText = response.pagination.currentPage.page+" / "+response.pagination.currentPage.last;
    paginationSection.appendChild(a);
    a = createHtmlElement({tag:"a",className:"responsive_pegination"});
    a.innerText = ">";
    if(response.pagination.nextPage !== undefined){
        a.dataset.url = response.pagination.nextPage.url;
        a.addEventListener("click", paginationClicked)
        a.classList.add("clickable");
    }
    paginationSection.appendChild(a);


    a = createHtmlElement({tag:"a",className:"pagination_button"});
    a.innerText = "Last";
    if(response.pagination.lastPage !== undefined){
        a.dataset.url = response.pagination.lastPage.url;
        a.addEventListener("click", paginationClicked)
        a.classList.add("clickable");
    }
    paginationSection.appendChild(a);


    a = createHtmlElement({tag:"a",className:"responsive_pegination"});
    a.innerText = ">>";
    if(response.pagination.lastPage !== undefined){
        a.dataset.url = response.pagination.lastPage.url;
        a.addEventListener("click", paginationClicked)
        a.classList.add("clickable");
    }
    paginationSection.appendChild(a);


    return paginationSection;
};

let paginationClicked = event =>{
    CallForshowTable(event.currentTarget);
};

function callCommonUrl()
{
    const myHeaders = new Headers();
    myHeaders.append('Content-Type', 'application/json');
    myHeaders.append("X-Requested-With", "XMLHttpRequest");

    fetch(url,{headers: myHeaders}).then(function(response) {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        // window.sessionStorage.setItem("csrf",response.csrf);
        return response.json();
        })
    .then(displayMainSection);
}

window.addEventListener('load', (event) => {
    if(window.sessionStorage.getItem("api-token") == undefined && window.sessionStorage.getItem("url") == undefined){
        callCommonUrl();
    }else{
        let element = document.createElement("b");
        element.dataset.url = window.sessionStorage.getItem("sidebarUrl");
        CallForshowTable(element);
    }
});
