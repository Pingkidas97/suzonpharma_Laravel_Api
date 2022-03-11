var token='';
let showError = (element, error)=>{
    let span = document.createElement("SPAN");
    span.className = "error";
    span.innerText = error;
    element.insertAdjacentElement("afterend", span);
};


function tableDisplayBody(mainContent){
    let type=mainContent.type;
    if(type=='doctorList')
    {
        showDoctorTable(mainContent);
        doctortoggle_button()
    }
    if(type=='cipList')
    {
        showCipTable(mainContent);
    }
}
function changeSidebar(evt)
{
    document.querySelectorAll(".sidebar_item.active").forEach((ele,i,arr)=>{
        ele.classList.remove("active");
    });
    let ele = evt.currentTarget;
    ele.classList.add('active');
    let url = ele.dataset.url;
    const myHeaders = new Headers();
    myHeaders.append('Content-Type', 'application/json');
    myHeaders.append('Authorization','Bearer ' + token);
    myHeaders.append("X-Requested-With", "XMLHttpRequest");
    fetch(url,{headers: myHeaders}).then(function(response) {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
        })
    .then(tableDisplayBody);

}
initialiseMenubar =()=>{
        document.querySelectorAll('.sidebar_item').forEach((ele,i,arr)=>{
        ele.addEventListener('click',changeSidebar);
    });
}
