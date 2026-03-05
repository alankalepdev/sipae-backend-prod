hostReporteador=$1
puertoReporteador=$2
urlReporteador=$3

curl -s -o /dev/null -I -w "%{http_code}" --connect-timeout 60 --url "$hostReporteador:$puertoReporteador$urlReporteador/rest_v2/serverInfo"
#"http://192.168.15.110:8010/jasperserver/rest_v2/serverInfo"
