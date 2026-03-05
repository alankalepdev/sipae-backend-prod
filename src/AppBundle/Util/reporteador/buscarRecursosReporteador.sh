parametrosReporte=$1
pathReporteador=$2
curl -G --header "accept:application/json" --data $parametrosReporte --connect-timeout 60 --url $pathReporteador
#"http://192.168.15.110:8010/jasperserver/rest_v2/resources/"