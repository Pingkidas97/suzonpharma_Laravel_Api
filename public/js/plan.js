function planContent(mainContent){

    document.getElementById("mainSection").innerHTML='';
    var header = createHtmlElement({tag:"header",className:'mainHeader'});
    var div = createHtmlElement({tag:"div",className:'breadcrumbs'});
    var span = createHtmlElement({tag:"span",innerText:'Dashboard',className:'sidebar_item'});
    span.dataset.url=mainContent.dashboardUrl;
    div.appendChild(span);
    var span = createHtmlElement({tag:"span",innerText:' > Plan',});
    div.appendChild(span);
    header.appendChild(div);
    var main=document.getElementById("mainSection");
    main.className='mainfortable';
    document.getElementById("mainSection").innerHTML='';
    document.querySelector("#mainSection").appendChild(header);



    var left_section=createHtmlElement({tag:"section",className:"left_section"});
        var calenderTable=createHtmlElement({tag:"table",id:"calenderTable"});
            var thead=createHtmlElement({tag:"thead"});
                var tr=createHtmlElement({tag:"tr"});
                    var th=createHtmlElement({tag:"th",innerText:mainContent.month+", "+mainContent.year});
                    th.colSpan="7";
                tr.appendChild(th);
            thead.appendChild(tr);
                 var tr=createTableHeader(['mon','tue','wed','thu','fri','sat','sun']);
            thead.appendChild(tr);
        calenderTable.appendChild(thead);
        var tbody=createHtmlElement({tag:"tbody",id:"calender"});
        calenderTable.appendChild(tbody);


    left_section.appendChild(calenderTable);

document.querySelector('#mainSection').appendChild(left_section);


}
function showPlanFormData(mainContent)
{
 alert('jhgcj');
}
