[Lichen Markdown](https://codeberg.org/ukrudt-net/lichen-markdown)을 GitHub Pages용으로 구성

## 명령어
```bash
# 개발 서버 실행
./run_dev.sh

# 정적 사이트 빌드 (PHP 8.2 이상 필요)
./run_build.sh

# 최신 릴리스로 업데이트
./update.sh

# 특정 버전으로 업데이트
./update.sh /path/to/lichen-markdown 1.1.0
```

## GitHub Pages 배포

1. 저장소의 **Settings → Pages → Build and deployment → Source**를 **GitHub Actions**로 설정
2. 변경사항을 `main` 브랜치에 push



[MIT License](LICENSE)
