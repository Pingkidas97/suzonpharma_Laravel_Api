function CallForEditForm(url)
{
    const myHeaders = new Headers();
    myHeaders.append('Content-Type', 'application/json');
    myHeaders.append('Authorization','Bearer ' + window.sessionStorage.getItem("api-token"));
    myHeaders.append("X-Requested-With", "XMLHttpRequest");
    fetch(url,{headers: myHeaders}).then(function(response) {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
        })
    .then(displayMainSection);
}
function edit_url(evt)
{
    let url = evt.currentTarget.dataset.url;
    CallForEditForm(url);

}

function editForm()
{
    document.querySelectorAll(".editimg,.editPlan").forEach((ele,i,arr)=>{
        ele.addEventListener('click',edit_url);
    });
    document.querySelectorAll(".new_plan").forEach((ele,i,arr)=>{
        ele.addEventListener("click", (evt)=>{
            showPlanFormData({
                url:evt.currentTarget.dataset.storeUrl,
                works:JSON.parse(evt.currentTarget.dataset.works),
                durations:JSON.parse(evt.currentTarget.dataset.durations),
                adminHQ:JSON.parse(evt.currentTarget.dataset.adminHQ),
                date:JSON.parse(evt.currentTarget.dataset.date),
                showdate:JSON.parse(evt.currentTarget.dataset.showdate),
                csrf:evt.currentTarget.dataset.csrf
            });
            initializeWorkTypeChange();
            closePopUpForm();
            storePopUpForm();
        });
    });
    document.querySelectorAll(".editHalfPlan").forEach((ele,i,arr)=>{
        ele.addEventListener("click", (evt)=>{
            let mainContent = {
                firstUrl:evt.currentTarget.dataset.FirstUrl,
                secondUrl:evt.currentTarget.dataset.SecondUrl,
                FirstClass:evt.currentTarget.dataset.FirstClass,
                SecondClass:evt.currentTarget.dataset.SecondClass,
                csrf:evt.currentTarget.dataset.csrf,

            };
            if(evt.currentTarget.dataset.works != undefined){
                mainContent.works = JSON.parse(evt.currentTarget.dataset.works);
                mainContent.adminHQ = JSON.parse(evt.currentTarget.dataset.adminHQ);
                mainContent.date = JSON.parse(evt.currentTarget.dataset.date);
                mainContent.showdate = JSON.parse(evt.currentTarget.dataset.showdate);
                mainContent.durations = JSON.parse(evt.currentTarget.dataset.durations);
            }
            showhalfPlanFormData(mainContent);
                // initializeWorkTypeChange();
            closePopUpForm();
            editForm();
            // storePopUpForm();
        });

    });
}

