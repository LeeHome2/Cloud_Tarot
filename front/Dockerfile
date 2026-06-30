# 클라우드 타로 프론트 — Apache(httpd) 정적 서빙 + /api 리버스 프록시
FROM httpd:2.4-alpine

# 정적 파일 복사
COPY index.html /usr/local/apache2/htdocs/index.html
COPY js/ /usr/local/apache2/htdocs/js/

# 리버스 프록시 모듈 활성화(기본 비활성) + 커스텀 설정 Include
RUN sed -i \
      -e 's/^#LoadModule proxy_module/LoadModule proxy_module/' \
      -e 's/^#LoadModule proxy_http_module/LoadModule proxy_http_module/' \
      /usr/local/apache2/conf/httpd.conf \
 && echo "Include conf/extra/cloud-taro.conf" >> /usr/local/apache2/conf/httpd.conf

COPY apache.conf /usr/local/apache2/conf/extra/cloud-taro.conf

EXPOSE 80
CMD ["httpd-foreground"]
