ubicacionReporte=$1
parametrosReporte=$2
pathReporteador=$3
#curl --connect-timeout 60 --cookie-jar cookies.txt --data "j_username=profesor&j_password=12345" --url "http://192.168.15.110:8010/jasperserver/rest/login"
curl --http1.1 -G --header "accept:application/json" --data $parametrosReporte --output $ubicacionReporte --connect-timeout 60 --url $pathReporteador
#"http://192.168.15.110:8010/jasperserver/rest_v2/reports/reportes_de_prueba/reporte91110.pdf"
#"j_username=profesor&j_password=12345&claveInstitucion=holaMundo"