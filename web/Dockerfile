# 클라우드 타로 웹 — Apache + PHP (LAMP의 A+P)
FROM php:8.2-apache

# 확장 설치: PDO(MySQL 연동) + mbstring(한글 문자열 처리)
RUN apt-get update && apt-get install -y --no-install-recommends libonig-dev \
 && docker-php-ext-install pdo_mysql mbstring \
 && a2enmod rewrite \
 && rm -rf /var/lib/apt/lists/*

# 소스 복사 (Apache 웹루트)
COPY . /var/www/html/

# .env.example 등 불필요 파일 노출 방지(선택)
RUN rm -f /var/www/html/.env.example

EXPOSE 80
# 이미지 기본 CMD(apache2-foreground) 사용
