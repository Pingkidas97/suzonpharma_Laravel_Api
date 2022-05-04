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
    document.querySelectorAll(".editimg",".editPlan").forEach((ele,i,arr)=>{
        ele.addEventListener('click',edit_url);
    });
}

