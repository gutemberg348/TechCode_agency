(function(){
    const menuBtn = document.getElementById('menu-btn');
    const mobileNav = document.querySelector('nav.mobile');
    let overlay = document.querySelector('.overlay-menu');

    if(!overlay){
        overlay = document.createElement('div');
        overlay.className = 'overlay-menu';
        document.body.appendChild(overlay);
    }

    function closeMenu(){
        document.body.classList.remove('menu-open');
        if(menuBtn){
            menuBtn.classList.remove('active');
            menuBtn.setAttribute('aria-expanded','false');
        }
        if(mobileNav){
            mobileNav.classList.remove('active');
        }
        overlay.classList.remove('active');
    }

    function openMenu(){
        document.body.classList.add('menu-open');
        if(menuBtn){
            menuBtn.classList.add('active');
            menuBtn.setAttribute('aria-expanded','true');
        }
        if(mobileNav){
            mobileNav.classList.add('active');
        }
        overlay.classList.add('active');
    }

    if(menuBtn && mobileNav){
        menuBtn.addEventListener('click', function(){
            mobileNav.classList.contains('active') ? closeMenu() : openMenu();
        });
        overlay.addEventListener('click', closeMenu);
        mobileNav.querySelectorAll('a').forEach(function(link){
            link.addEventListener('click', closeMenu);
        });
    }

    document.addEventListener('keydown', function(event){
        if(event.key === 'Escape'){
            closeMenu();
            closePortfolioModal();
        }
    });

    const canTilt = window.matchMedia('(pointer:fine)').matches && !window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if(canTilt){
        document.querySelectorAll('[data-tilt]').forEach(function(card){
            let bounds = null;
            let frameId = 0;
            let pointerX = 0;
            let pointerY = 0;
            let originalInlineTransform = '';
            let baseTransform = '';

            function applyTilt(){
                frameId = 0;
                if(!bounds){
                    return;
                }

                const x = Math.max(-.5, Math.min(.5, (pointerX - bounds.left) / bounds.width - .5));
                const y = Math.max(-.5, Math.min(.5, (pointerY - bounds.top) / bounds.height - .5));
                const prefix = baseTransform && baseTransform !== 'none' ? baseTransform + ' ' : '';
                card.style.transform = prefix + 'perspective(1000px) rotateX(' + (-y * 4.5).toFixed(2) + 'deg) rotateY(' + (x * 5.5).toFixed(2) + 'deg) translate3d(0,-3px,0)';
            }

            function resetTilt(){
                if(frameId){
                    cancelAnimationFrame(frameId);
                    frameId = 0;
                }
                bounds = null;
                card.classList.remove('is-tilting');
                card.style.transform = originalInlineTransform;
            }

            card.addEventListener('pointerenter', function(){
                originalInlineTransform = card.style.transform;
                baseTransform = getComputedStyle(card).transform;
                bounds = card.getBoundingClientRect();
                card.classList.add('is-tilting');
            });

            card.addEventListener('pointermove', function(event){
                if(!bounds){
                    return;
                }
                pointerX = event.clientX;
                pointerY = event.clientY;
                if(!frameId){
                    frameId = requestAnimationFrame(applyTilt);
                }
            }, {passive:true});

            card.addEventListener('pointerleave', resetTilt);
            card.addEventListener('pointercancel', resetTilt);
        });
    }

    document.querySelectorAll('.pergunta-single h3').forEach(function(question){
        question.addEventListener('click', function(){
            const answer = question.nextElementSibling;
            if(!answer){
                return;
            }
            answer.style.display = answer.style.display === 'block' ? 'none' : 'block';
        });
    });

    document.querySelectorAll('.tab-btn[data-tab]').forEach(function(button){
        button.addEventListener('click', function(){
            const wrapper = button.closest('.tabs-wrapper');
            if(!wrapper){
                return;
            }
            wrapper.querySelectorAll('.tab-btn').forEach(function(btn){
                btn.classList.remove('active');
            });
            wrapper.querySelectorAll('.tab-pane').forEach(function(pane){
                pane.classList.remove('active');
            });
            button.classList.add('active');
            const pane = wrapper.querySelector('#' + button.dataset.tab);
            if(pane){
                pane.classList.add('active');
            }
        });
    });

    const showcase = document.querySelector('.showcase-shell');
    if(showcase){
        const viewport = showcase.querySelector('.showcase-viewport');
        const track = showcase.querySelector('.showcase-track');
        const slides = Array.from(showcase.querySelectorAll('.showcase-slide'));
        const dots = Array.from(showcase.querySelectorAll('.showcase-dots button'));
        const arrows = showcase.querySelectorAll('.showcase-arrows button');
        const mobileQuery = window.matchMedia('(max-width: 800px)');
        let activeSlide = 0;
        let pointerStart = null;
        let scrollFrame = null;

        function setActive(index, shouldMove){
            activeSlide = (index + slides.length) % slides.length;

            slides.forEach(function(slide, slideIndex){
                slide.classList.toggle('is-active', slideIndex === activeSlide);
            });

            dots.forEach(function(dot, dotIndex){
                const isActive = dotIndex === activeSlide;
                dot.classList.toggle('is-active', isActive);
                dot.setAttribute('aria-selected', isActive ? 'true' : 'false');
            });

            if(shouldMove === false){
                return;
            }

            if(mobileQuery.matches){
                viewport.scrollTo({
                    left:slides[activeSlide].offsetLeft - track.offsetLeft,
                    behavior:'smooth'
                });
            }else{
                track.style.transform = 'translateX(-' + (activeSlide * 100) + '%)';
            }
        }

        dots.forEach(function(dot){
            dot.addEventListener('click', function(){
                setActive(Number(dot.dataset.slide || 0));
            });
        });

        arrows.forEach(function(arrow){
            arrow.addEventListener('click', function(){
                setActive(activeSlide + (arrow.dataset.direction === 'next' ? 1 : -1));
            });
        });

        viewport.addEventListener('keydown', function(event){
            if(event.key === 'ArrowRight'){
                event.preventDefault();
                setActive(activeSlide + 1);
            }
            if(event.key === 'ArrowLeft'){
                event.preventDefault();
                setActive(activeSlide - 1);
            }
        });

        viewport.addEventListener('pointerdown', function(event){
            if(mobileQuery.matches || event.target.closest('button')){
                return;
            }
            pointerStart = event.clientX;
            viewport.classList.add('is-dragging');
            viewport.setPointerCapture(event.pointerId);
        });

        viewport.addEventListener('pointerup', function(event){
            if(pointerStart === null){
                return;
            }
            const distance = event.clientX - pointerStart;
            viewport.classList.remove('is-dragging');
            pointerStart = null;
            if(Math.abs(distance) > 55){
                setActive(activeSlide + (distance < 0 ? 1 : -1));
            }
        });

        viewport.addEventListener('pointercancel', function(){
            pointerStart = null;
            viewport.classList.remove('is-dragging');
        });

        viewport.addEventListener('scroll', function(){
            if(!mobileQuery.matches || scrollFrame){
                return;
            }
            scrollFrame = requestAnimationFrame(function(){
                let nearestIndex = 0;
                let nearestDistance = Infinity;
                slides.forEach(function(slide, index){
                    const distance = Math.abs(slide.offsetLeft - track.offsetLeft - viewport.scrollLeft);
                    if(distance < nearestDistance){
                        nearestDistance = distance;
                        nearestIndex = index;
                    }
                });
                setActive(nearestIndex, false);
                scrollFrame = null;
            });
        }, {passive:true});

        function handleShowcaseMode(){
            if(mobileQuery.matches){
                track.style.transform = '';
                setActive(activeSlide);
            }else{
                viewport.scrollLeft = 0;
                setActive(activeSlide);
            }
        }

        if(typeof mobileQuery.addEventListener === 'function'){
            mobileQuery.addEventListener('change', handleShowcaseMode);
        }else{
            mobileQuery.addListener(handleShowcaseMode);
        }

        setActive(0, false);
    }

    const modal = document.getElementById('projectModal');
    const modalContent = modal ? modal.querySelector('.modal-content') : null;
    const modalLeft = modal ? modal.querySelector('.modal-left') : null;
    const modalImg = document.getElementById('modalImg');
    const modalTitle = document.getElementById('modalTitle');
    const modalDesc = document.getElementById('modalDesc');
    const modalTechs = document.getElementById('modalTechs');
    const modalLink = document.getElementById('modalLink');

    function closePortfolioModal(){
        if(!modal){
            return;
        }
        modal.classList.remove('active');
        document.body.style.overflow = '';
    }

    window.closeModal = closePortfolioModal;

    function openPortfolioModal(card){
        if(!modal || !card){
            return;
        }
        if(modalTitle){
            modalTitle.innerText = card.dataset.title || '';
        }
        if(modalDesc){
            modalDesc.innerText = card.dataset.desc || '';
        }
        const hasPreview = Boolean(card.dataset.img);
        if(modalContent){
            modalContent.classList.toggle('no-preview', !hasPreview);
        }
        if(modalLeft){
            modalLeft.hidden = !hasPreview;
        }
        if(modalImg && hasPreview){
            modalImg.src = card.dataset.img;
            modalImg.alt = card.dataset.title || 'Projeto';
        }else if(modalImg){
            modalImg.removeAttribute('src');
            modalImg.alt = '';
        }
        if(modalLink){
            modalLink.href = card.dataset.link || '#';
            modalLink.style.display = card.dataset.link && card.dataset.link !== '#' ? 'inline-flex' : 'none';
            const linkLabel = card.dataset.linkLabel || 'Acessar projeto';
            modalLink.innerHTML = '';
            modalLink.appendChild(document.createTextNode(linkLabel + ' '));
            const linkIcon = document.createElement('i');
            linkIcon.className = linkLabel.toLowerCase().includes('github') ? 'fab fa-github' : 'fas fa-external-link-alt';
            modalLink.appendChild(linkIcon);
        }
        if(modalTechs){
            modalTechs.innerHTML = '';
            (card.dataset.tech || '').split(',').map(function(item){
                return item.trim();
            }).filter(Boolean).forEach(function(tech){
                const span = document.createElement('span');
                span.innerText = tech;
                modalTechs.appendChild(span);
            });
        }
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    if(modal){
        document.querySelectorAll('.project-open').forEach(function(button){
            button.addEventListener('click', function(){
                openPortfolioModal(button.closest('[data-project]'));
            });
        });

        modal.addEventListener('click', function(event){
            if(event.target === modal){
                closePortfolioModal();
            }
        });
    }

    function initGlobe(){
        const container = document.getElementById('globe-canvas-container');
        if(!container){
            return;
        }

        const hero = container.closest('.hero-cinematic') || container;
        const orbitPanel = hero.querySelector('[data-hero-orbit]');
        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const compactScene = window.matchMedia('(max-width: 900px)').matches;
        const saveData = Boolean(navigator.connection && navigator.connection.saveData);
        const limitedHardware = Boolean(navigator.hardwareConcurrency && navigator.hardwareConcurrency <= 4);
        const staticScene = reducedMotion || compactScene || saveData || limitedHardware || typeof THREE === 'undefined';

        if(staticScene){
            container.classList.add('is-fallback');
            return;
        }

        const scene = new THREE.Scene();
        const camera = new THREE.PerspectiveCamera(58, 1, 0.1, 160);
        let renderer;

        try{
            renderer = new THREE.WebGLRenderer({
                alpha:true,
                antialias:false,
                powerPreference:'high-performance'
            });
        }catch(error){
            container.classList.add('is-fallback');
            return;
        }

        renderer.setClearColor(0x000000, 0);
        renderer.setPixelRatio(1);
        container.innerHTML = '';
        container.appendChild(renderer.domElement);

        let randomSeed = 7319;
        function random(){
            randomSeed = (randomSeed * 16807) % 2147483647;
            return (randomSeed - 1) / 2147483646;
        }

        const group = new THREE.Group();
        const globeGeometry = new THREE.IcosahedronGeometry(9.4, 1);
        const globe = new THREE.Mesh(
            globeGeometry,
            new THREE.MeshBasicMaterial({
                color:0x00e7ff,
                wireframe:true,
                transparent:true,
                opacity:.4
            })
        );
        group.add(globe);

        const innerGlobe = new THREE.Mesh(
            new THREE.IcosahedronGeometry(8.85, 1),
            new THREE.MeshBasicMaterial({
                color:0x168cff,
                wireframe:true,
                transparent:true,
                opacity:.13
            })
        );
        innerGlobe.rotation.set(.28,-.34,.1);
        group.add(innerGlobe);

        const globePoints = new THREE.Points(
            new THREE.IcosahedronGeometry(9.48, 1),
            new THREE.PointsMaterial({
                color:0xbef8ff,
                size:.075,
                transparent:true,
                opacity:.82,
                blending:THREE.AdditiveBlending,
                depthWrite:false
            })
        );
        group.add(globePoints);

        const ringMaterial = new THREE.MeshBasicMaterial({
            color:0x168cff,
            wireframe:true,
            transparent:true,
            opacity:.3,
            blending:THREE.AdditiveBlending
        });
        const rings = [];

        for(let i = 0; i < 1; i++){
            const ring = new THREE.Mesh(new THREE.TorusGeometry(11.2 + i * 1.35, .018, 5, 72), ringMaterial);
            ring.rotation.x = Math.PI / 2.5 + i * .38;
            ring.rotation.y = .28 + i * .74;
            rings.push(ring);
            group.add(ring);
        }

        const fieldPositions = [];
        const fieldCount = 42;
        for(let i = 0; i < fieldCount; i++){
            fieldPositions.push(
                (random() - .5) * 38,
                (random() - .5) * 30,
                (random() - .5) * 25
            );
        }

        const fieldGeometry = new THREE.BufferGeometry();
        fieldGeometry.setAttribute('position', new THREE.Float32BufferAttribute(fieldPositions, 3));
        const field = new THREE.Points(fieldGeometry, new THREE.PointsMaterial({
            color:0x27d7ff,
            size:.12,
            transparent:true,
            opacity:.66,
            blending:THREE.AdditiveBlending,
            depthWrite:false
        }));
        group.add(field);

        const connectionPositions = [];
        const connectionCount = 8;
        for(let i = 0; i < connectionCount; i++){
            const theta = random() * Math.PI * 2;
            const phi = Math.acos(2 * random() - 1);
            const thetaEnd = theta + (random() - .5) * .72;
            const phiEnd = Math.max(.1, Math.min(Math.PI - .1, phi + (random() - .5) * .58));
            const radius = 9.48;
            connectionPositions.push(
                radius * Math.sin(phi) * Math.cos(theta),
                radius * Math.cos(phi),
                radius * Math.sin(phi) * Math.sin(theta),
                radius * Math.sin(phiEnd) * Math.cos(thetaEnd),
                radius * Math.cos(phiEnd),
                radius * Math.sin(phiEnd) * Math.sin(thetaEnd)
            );
        }

        const connectionGeometry = new THREE.BufferGeometry();
        connectionGeometry.setAttribute('position', new THREE.Float32BufferAttribute(connectionPositions, 3));
        const connections = new THREE.LineSegments(connectionGeometry, new THREE.LineBasicMaterial({
            color:0x8cf4ff,
            transparent:true,
            opacity:.26,
            blending:THREE.AdditiveBlending
        }));
        group.add(connections);

        scene.add(group);
        camera.position.z = 29;

        let frameId = 0;
        let isVisible = true;
        let pointerX = 0;
        let pointerY = 0;
        let smoothX = 0;
        let smoothY = 0;
        let lastRenderTime = performance.now();
        const introStarted = lastRenderTime;
        const frameInterval = 1000 / 20;

        function updateSize(){
            const width = Math.max(1, hero.clientWidth);
            const height = Math.max(1, hero.clientHeight);
            const mobile = width <= 900;

            camera.aspect = width / height;
            camera.updateProjectionMatrix();
            renderer.setSize(Math.max(1, Math.round(width * .62)), Math.max(1, Math.round(height * .62)), false);
            group.position.x = mobile ? 0 : 6.4;
            group.position.y = mobile ? -2.1 : 0;
            group.scale.setScalar(mobile ? .69 : 1);
            renderer.render(scene, camera);
        }

        function renderFrame(time){
            frameId = 0;
            if(!isVisible || document.hidden){
                return;
            }

            if(!reducedMotion && time - lastRenderTime < frameInterval){
                frameId = requestAnimationFrame(renderFrame);
                return;
            }

            const delta = Math.min(50, time - lastRenderTime);
            lastRenderTime = time;
            const intro = Math.min(1, (time - introStarted) / 1150);
            const easedIntro = 1 - Math.pow(1 - intro, 3);
            const targetScale = (hero.clientWidth <= 900 ? .69 : 1) * (.78 + easedIntro * .22);

            smoothX += (pointerX - smoothX) * .045;
            smoothY += (pointerY - smoothY) * .045;
            group.scale.setScalar(targetScale);
            group.rotation.y += delta * .00016;
            group.rotation.x = -.08 + smoothY * .12;
            group.rotation.z = smoothX * .035;
            innerGlobe.rotation.y -= delta * .00024;
            globePoints.rotation.y += delta * .00008;
            field.rotation.y -= delta * .000025;
            connections.rotation.y += delta * .0001;

            rings.forEach(function(ring, index){
                ring.rotation.z += delta * (.00007 + index * .000025);
            });

            camera.position.x += (smoothX * .8 - camera.position.x) * .025;
            camera.position.y += (-smoothY * .55 - camera.position.y) * .025;
            renderer.render(scene, camera);

            if(!reducedMotion){
                frameId = requestAnimationFrame(renderFrame);
            }
        }

        function startRendering(){
            if(frameId || reducedMotion || !isVisible || document.hidden){
                renderer.render(scene, camera);
                return;
            }
            lastRenderTime = performance.now() - frameInterval;
            frameId = requestAnimationFrame(renderFrame);
        }

        function stopRendering(){
            if(frameId){
                cancelAnimationFrame(frameId);
                frameId = 0;
            }
        }

        function updatePointer(event){
            const rect = hero.getBoundingClientRect();
            pointerX = ((event.clientX - rect.left) / rect.width - .5) * 2;
            pointerY = ((event.clientY - rect.top) / rect.height - .5) * 2;

            if(orbitPanel){
                orbitPanel.style.setProperty('--orbit-rx', (-pointerY * 1.8).toFixed(2) + 'deg');
                orbitPanel.style.setProperty('--orbit-ry', (pointerX * 2.6).toFixed(2) + 'deg');
            }
        }

        if(window.matchMedia('(pointer:fine)').matches && !reducedMotion){
            hero.addEventListener('pointermove', updatePointer, {passive:true});
            hero.addEventListener('pointerleave', function(){
                pointerX = 0;
                pointerY = 0;
                if(orbitPanel){
                    orbitPanel.style.setProperty('--orbit-rx', '0deg');
                    orbitPanel.style.setProperty('--orbit-ry', '0deg');
                }
            }, {passive:true});
        }

        if('IntersectionObserver' in window){
            const observer = new IntersectionObserver(function(entries){
                isVisible = entries[0].isIntersecting;
                hero.classList.toggle('is-scene-paused', !isVisible);
                isVisible ? startRendering() : stopRendering();
            }, {threshold:.01});
            observer.observe(hero);
        }

        document.addEventListener('visibilitychange', function(){
            document.hidden ? stopRendering() : startRendering();
        });

        if('ResizeObserver' in window){
            const resizeObserver = new ResizeObserver(updateSize);
            resizeObserver.observe(hero);
        }else{
            window.addEventListener('resize', updateSize);
        }

        updateSize();
        reducedMotion ? renderer.render(scene, camera) : startRendering();
    }

    function initLightHeroScene(container){
        const hero = container.closest('.hero-cinematic');
        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const orbitPanel = hero ? hero.querySelector('[data-hero-orbit]') : null;

        if(!hero || reducedMotion){
            container.classList.add('is-fallback');
            return;
        }

        const canvas = document.createElement('canvas');
        const context = canvas.getContext('2d', {alpha:true});
        if(!context){
            container.classList.add('is-fallback');
            return;
        }

        canvas.setAttribute('aria-hidden', 'true');
        container.innerHTML = '';
        container.classList.remove('is-fallback');
        container.classList.add('is-canvas-scene');
        container.appendChild(canvas);

        let seed = 9417;
        function random(){
            seed = (seed * 16807) % 2147483647;
            return (seed - 1) / 2147483646;
        }

        const stars = Array.from({length:64}, function(){
            return {
                x:random(),
                y:random(),
                size:.45 + random() * 1.25,
                alpha:.18 + random() * .58,
                speed:.0015 + random() * .003,
                phase:random() * Math.PI * 2
            };
        });

        const shards = Array.from({length:22}, function(){
            return {
                x:random(),
                y:random(),
                size:2.5 + random() * 5,
                speed:.12 + random() * .22,
                phase:random() * Math.PI * 2,
                alpha:.12 + random() * .3
            };
        });

        const networkNodes = Array.from({length:17}, function(){
            const longitude = random() * Math.PI * 2;
            const latitude = Math.acos(2 * random() - 1) - Math.PI / 2;
            return {
                x:Math.cos(latitude) * Math.cos(longitude),
                y:Math.sin(latitude),
                z:Math.cos(latitude) * Math.sin(longitude)
            };
        });

        const networkLinks = [
            [0,1],[1,2],[2,3],[3,4],[4,5],[5,0],
            [2,7],[7,8],[8,9],[9,3],[5,10],[10,11],
            [11,12],[12,6],[6,1],[8,13],[13,14],[14,4],
            [10,15],[15,16],[16,7]
        ];

        let width = 1;
        let height = 1;
        let compact = false;
        let frameId = 0;
        let lastFrame = 0;
        let isVisible = true;
        let pointerX = 0;
        let pointerY = 0;
        let smoothX = 0;
        let smoothY = 0;

        function resizeScene(){
            const cssWidth = Math.max(1, hero.clientWidth);
            const cssHeight = Math.max(1, hero.clientHeight);
            compact = cssWidth <= 900;
            const scale = Math.min(1, (compact ? 520 : 900) / cssWidth, (compact ? 900 : 650) / cssHeight);
            width = Math.max(1, Math.round(cssWidth * scale));
            height = Math.max(1, Math.round(cssHeight * scale));

            if(canvas.width !== width || canvas.height !== height){
                canvas.width = width;
                canvas.height = height;
                context.imageSmoothingEnabled = true;
            }
            drawScene(performance.now());
        }

        function projectPoint(point, rotationY, rotationX, centerX, centerY, radius){
            const cosY = Math.cos(rotationY);
            const sinY = Math.sin(rotationY);
            const x1 = point.x * cosY + point.z * sinY;
            const z1 = -point.x * sinY + point.z * cosY;
            const cosX = Math.cos(rotationX);
            const sinX = Math.sin(rotationX);
            const y2 = point.y * cosX - z1 * sinX;
            const z2 = point.y * sinX + z1 * cosX;
            const perspective = 3.4 / (3.4 - z2);

            return {
                x:centerX + x1 * radius * perspective,
                y:centerY + y2 * radius * perspective,
                z:z2
            };
        }

        function drawSphereCurve(points, rotationY, rotationX, centerX, centerY, radius, alpha){
            context.beginPath();
            points.forEach(function(point, index){
                const projected = projectPoint(point, rotationY, rotationX, centerX, centerY, radius);
                if(index === 0){
                    context.moveTo(projected.x, projected.y);
                }else{
                    context.lineTo(projected.x, projected.y);
                }
            });
            context.strokeStyle = 'rgba(0,231,255,' + alpha + ')';
            context.lineWidth = compact ? 1.05 : .75;
            context.stroke();
        }

        function drawOrbit(centerX, centerY, radiusX, radiusY, rotation, phase, time, color){
            context.save();
            context.translate(centerX, centerY);
            context.rotate(rotation);
            context.beginPath();
            context.ellipse(0, 0, radiusX, radiusY, 0, 0, Math.PI * 2);
            context.strokeStyle = color;
            context.lineWidth = compact ? 1.1 : .9;
            context.stroke();

            const angle = time * .00036 + phase;
            const satelliteX = Math.cos(angle) * radiusX;
            const satelliteY = Math.sin(angle) * radiusY;
            context.beginPath();
            context.arc(satelliteX, satelliteY, 3.2, 0, Math.PI * 2);
            context.fillStyle = '#00e7ff';
            context.fill();
            context.beginPath();
            context.arc(satelliteX, satelliteY, 6.4, 0, Math.PI * 2);
            context.strokeStyle = 'rgba(0,231,255,.25)';
            context.stroke();
            context.restore();
        }

        function drawScene(time){
            context.clearRect(0, 0, width, height);
            const seconds = time * .001;
            smoothX += (pointerX - smoothX) * .05;
            smoothY += (pointerY - smoothY) * .05;

            stars.forEach(function(star){
                const x = ((star.x + seconds * star.speed) % 1) * width;
                const y = (star.y + Math.sin(seconds * .45 + star.phase) * .006) * height;
                context.fillStyle = 'rgba(115,238,255,' + star.alpha + ')';
                context.fillRect(x, y, star.size, star.size);
            });

            shards.forEach(function(shard, index){
                if(compact && index > 11){
                    return;
                }
                const x = shard.x * width + Math.sin(seconds * shard.speed + shard.phase) * 13;
                const y = shard.y * height + Math.cos(seconds * shard.speed * .8 + shard.phase) * 9;
                context.save();
                context.translate(x, y);
                context.rotate(seconds * shard.speed + shard.phase);
                context.beginPath();
                context.moveTo(0, -shard.size);
                context.lineTo(shard.size * .72, shard.size * .62);
                context.lineTo(-shard.size * .72, shard.size * .62);
                context.closePath();
                context.strokeStyle = 'rgba(22,140,255,' + shard.alpha + ')';
                context.lineWidth = .7;
                context.stroke();
                context.restore();
            });

            const baseCenterX = compact ? width * .52 : width * .72;
            const baseCenterY = compact ? height * .54 : height * .51;
            const radius = Math.min(width * (compact ? .55 : .27), height * (compact ? .2 : .37));
            const centerX = baseCenterX + smoothX * radius * .12;
            const centerY = baseCenterY + smoothY * radius * .08;
            const rotationY = seconds * .22;
            const rotationX = -.18 + smoothY * .08;

            for(let latitudeIndex = -3; latitudeIndex <= 3; latitudeIndex++){
                const latitude = latitudeIndex * Math.PI / 8;
                const latitudePoints = [];
                for(let step = 0; step <= 42; step++){
                    const longitude = step / 42 * Math.PI * 2;
                    latitudePoints.push({
                        x:Math.cos(latitude) * Math.cos(longitude),
                        y:Math.sin(latitude),
                        z:Math.cos(latitude) * Math.sin(longitude)
                    });
                }
                drawSphereCurve(latitudePoints, rotationY, rotationX, centerX, centerY, radius, compact ? .29 : .17);
            }

            for(let longitudeIndex = 0; longitudeIndex < 11; longitudeIndex++){
                const longitude = longitudeIndex / 11 * Math.PI * 2;
                const longitudePoints = [];
                for(let step = 0; step <= 28; step++){
                    const latitude = -Math.PI / 2 + step / 28 * Math.PI;
                    longitudePoints.push({
                        x:Math.cos(latitude) * Math.cos(longitude),
                        y:Math.sin(latitude),
                        z:Math.cos(latitude) * Math.sin(longitude)
                    });
                }
                drawSphereCurve(longitudePoints, rotationY, rotationX, centerX, centerY, radius, compact ? .33 : .2);
            }

            const projectedNodes = networkNodes.map(function(node){
                return projectPoint(node, rotationY, rotationX, centerX, centerY, radius);
            });
            networkLinks.forEach(function(link){
                const first = projectedNodes[link[0]];
                const second = projectedNodes[link[1]];
                const averageDepth = Math.max(0, Math.min(1, ((first.z + second.z) * .5 + 1) * .5));
                const alpha = (compact ? .16 : .09) + averageDepth * (compact ? .24 : .19);
                context.beginPath();
                context.moveTo(first.x, first.y);
                context.lineTo(second.x, second.y);
                context.strokeStyle = 'rgba(140,244,255,' + alpha + ')';
                context.lineWidth = .75;
                context.stroke();
            });

            projectedNodes.forEach(function(node, index){
                if(node.z < -.45 || (compact && index > 10)){
                    return;
                }
                context.beginPath();
                context.arc(node.x, node.y, node.z > .35 ? 2.2 : 1.35, 0, Math.PI * 2);
                context.fillStyle = node.z > .35 ? '#bffaff' : '#00aee8';
                context.fill();
            });

            drawOrbit(centerX, centerY, radius * 1.28, radius * .34, -.24, 0, time, 'rgba(0,231,255,.34)');
            drawOrbit(centerX, centerY, radius * 1.12, radius * .42, .7, 2.2, time * .82, 'rgba(22,140,255,.3)');
            drawOrbit(centerX, centerY, radius * 1.36, radius * .25, 1.32, 4.1, time * 1.08, 'rgba(140,244,255,.22)');
        }

        function animate(time){
            frameId = 0;
            if(!isVisible || document.hidden){
                return;
            }

            const interval = 1000 / (compact ? 22 : 24);
            if(time - lastFrame >= interval){
                lastFrame = time;
                drawScene(time);
            }
            frameId = requestAnimationFrame(animate);
        }

        function startScene(){
            if(!frameId && isVisible && !document.hidden){
                frameId = requestAnimationFrame(animate);
            }
        }

        function stopScene(){
            if(frameId){
                cancelAnimationFrame(frameId);
                frameId = 0;
            }
        }

        if(window.matchMedia('(pointer:fine)').matches){
            hero.addEventListener('pointermove', function(event){
                const rect = hero.getBoundingClientRect();
                pointerX = ((event.clientX - rect.left) / rect.width - .5) * 2;
                pointerY = ((event.clientY - rect.top) / rect.height - .5) * 2;
                if(orbitPanel){
                    orbitPanel.style.setProperty('--orbit-rx', (-pointerY * 1.4).toFixed(2) + 'deg');
                    orbitPanel.style.setProperty('--orbit-ry', (pointerX * 2).toFixed(2) + 'deg');
                }
            }, {passive:true});
            hero.addEventListener('pointerleave', function(){
                pointerX = 0;
                pointerY = 0;
                if(orbitPanel){
                    orbitPanel.style.setProperty('--orbit-rx', '0deg');
                    orbitPanel.style.setProperty('--orbit-ry', '0deg');
                }
            }, {passive:true});
        }

        if('IntersectionObserver' in window){
            const sceneObserver = new IntersectionObserver(function(entries){
                isVisible = entries[0].isIntersecting;
                hero.classList.toggle('is-scene-paused', !isVisible);
                isVisible ? startScene() : stopScene();
            }, {threshold:.01});
            sceneObserver.observe(hero);
        }

        document.addEventListener('visibilitychange', function(){
            document.hidden ? stopScene() : startScene();
        });

        if('ResizeObserver' in window){
            const resizeObserver = new ResizeObserver(resizeScene);
            resizeObserver.observe(hero);
        }else{
            window.addEventListener('resize', resizeScene);
        }

        resizeScene();
        startScene();
    }

    const globeContainer = document.getElementById('globe-canvas-container');
    if(globeContainer){
        initLightHeroScene(globeContainer);
    }
})();
