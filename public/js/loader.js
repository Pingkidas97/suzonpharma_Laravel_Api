function loader(){
    var div = createHtmlElement({tag:"div",className:'loaderBackground'});
    let xmlns = "http://www.w3.org/2000/svg";

    let svgFirst = document.createElementNS(xmlns, 'svg');
    svgFirst.setAttribute("width", "120");
    svgFirst.setAttribute("height", "120");
    svgFirst.setAttribute("class", "progress-ring clockwiseSpin ring1");
        let circleFirst = document.createElementNS(xmlns, 'circle');
        circleFirst.setAttribute("stroke", "#07b2d9");
        circleFirst.setAttribute("stroke-width", "4");
        circleFirst.setAttribute("fill", "transparent");
        circleFirst.setAttribute("stroke-dasharray", "280");
        circleFirst.setAttribute("cx", "60");
        circleFirst.setAttribute("cy", "60");
        circleFirst.setAttribute("r", "56");
        svgFirst.appendChild(circleFirst);
        div.appendChild(svgFirst);

        let svgSecond = document.createElementNS(xmlns, 'svg');
        svgSecond.setAttribute("width", "120");
        svgSecond.setAttribute("height", "120");
        svgSecond.setAttribute("class", "progress-ring clockwiseSpin ring1");
            let circleSecond = document.createElementNS(xmlns, 'circle');
            circleSecond.setAttribute("stroke", "#f2f2f2");
            circleSecond.setAttribute("stroke-width", "4");
            circleSecond.setAttribute("fill", "transparent");
            circleSecond.setAttribute("stroke-dasharray", "280");
            circleSecond.setAttribute("cx", "60");
            circleSecond.setAttribute("cy", "60");
            circleSecond.setAttribute("r", "56");
            svgSecond.appendChild(circleSecond);
            div.appendChild(svgSecond);

        let svgThird = document.createElementNS(xmlns, 'svg');
        svgThird.setAttribute("width", "120");
        svgThird.setAttribute("height", "120");
        svgThird.setAttribute("class", "progress-ring clockwiseSpin ring1");
            let circleThird = document.createElementNS(xmlns, 'circle');
            circleThird.setAttribute("stroke", "#077ad9");
            circleThirdt.setAttribute("stroke-width", "4");
            circleThird.setAttribute("fill", "transparent");
            circleThird.setAttribute("stroke-dasharray", "280");
            circleThird.setAttribute("cx", "60");
            circleThird.setAttribute("cy", "60");
            circleThird.setAttribute("r", "56");
            svgThird.appendChild(circleThird);
            div.appendChild(svgThird);

    document.getElementsByTagName("body")[0].appendChild(div);
}
