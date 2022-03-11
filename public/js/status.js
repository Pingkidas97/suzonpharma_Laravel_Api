function DoctorChangeStatus(url)
{
    alert(url);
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
function toggle_button(evt)
{
    button_area = evt.currentTarget;
    if(button_area.classList.contains('off')){
        button_area.classList.remove('off');
        button_area.nextElementSibling.value=1;
        let url = button_area.dataset.url;
        DoctorChangeStatus(url);
    }
    else
    {
        button_area.classList.add('off');
        button_area.nextElementSibling.value=0;
        DoctorChangeStatus(url);
    }



}

function doctortoggle_button()
{
        document.querySelectorAll('.button_area').forEach((ele,i,arr)=>{
        ele.addEventListener('click',toggle_button);
    });
}

